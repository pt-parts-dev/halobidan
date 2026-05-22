<?php

namespace App\Http\Controllers;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use App\Models\Schedule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BidanReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = AntenatalVisit::query()
            ->with(['patient', 'bidan', 'pregnancy'])
            ->when($request->filled('patient_id'), fn (Builder $builder): Builder => $builder->where('patient_id', $request->integer('patient_id')))
            ->when($request->filled('bidan_id'), fn (Builder $builder): Builder => $builder->where('bidan_id', $request->integer('bidan_id')))
            ->when($request->filled('kategori_risiko'), fn (Builder $builder): Builder => $builder->where('kategori_risiko', $request->string('kategori_risiko')))
            ->when($request->filled('tanggal_mulai'), fn (Builder $builder): Builder => $builder->whereDate('tanggal_kunjungan', '>=', $request->date('tanggal_mulai')))
            ->when($request->filled('tanggal_selesai'), fn (Builder $builder): Builder => $builder->whereDate('tanggal_kunjungan', '<=', $request->date('tanggal_selesai')))
            ->latest('tanggal_kunjungan');

        return view('reports.index', [
            'visits' => $query->paginate(15)->withQueryString(),
            'patients' => Patient::query()->orderBy('nama_lengkap')->get(['id', 'nama_lengkap']),
            'summary' => [
                'jumlah_kunjungan' => (clone $query)->count(),
                'pasien_aktif' => Patient::query()->whereHas('activePregnancy')->count(),
                'kunjungan_bulan_ini' => AntenatalVisit::query()
                    ->whereMonth('tanggal_kunjungan', now()->month)
                    ->whereYear('tanggal_kunjungan', now()->year)
                    ->count(),
                'risiko_tinggi' => AntenatalVisit::query()->where('kategori_risiko', 'tinggi')->count(),
                'terlambat_kontrol' => Schedule::query()
                    ->where('status', 'menunggu')
                    ->whereDate('tanggal_kunjungan', '<', now()->toDateString())
                    ->count(),
            ],
            'filters' => $request->only(['patient_id', 'bidan_id', 'kategori_risiko', 'tanggal_mulai', 'tanggal_selesai']),
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $filename = 'laporan-anc-'.now()->format('Ymd-His').'.csv';

        $visits = AntenatalVisit::query()
            ->with(['patient', 'bidan'])
            ->when($request->filled('patient_id'), fn (Builder $builder): Builder => $builder->where('patient_id', $request->integer('patient_id')))
            ->when($request->filled('kategori_risiko'), fn (Builder $builder): Builder => $builder->where('kategori_risiko', $request->string('kategori_risiko')))
            ->when($request->filled('tanggal_mulai'), fn (Builder $builder): Builder => $builder->whereDate('tanggal_kunjungan', '>=', $request->date('tanggal_mulai')))
            ->when($request->filled('tanggal_selesai'), fn (Builder $builder): Builder => $builder->whereDate('tanggal_kunjungan', '<=', $request->date('tanggal_selesai')))
            ->latest('tanggal_kunjungan')
            ->get();

        return response()->streamDownload(function () use ($visits): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Pasien', 'Bidan', 'Tekanan Darah', 'LILA', 'Assessment', 'Kategori Risiko']);

            foreach ($visits as $visit) {
                fputcsv($handle, [
                    optional($visit->tanggal_kunjungan)->format('Y-m-d'),
                    $visit->patient?->nama_lengkap,
                    $visit->bidan?->name,
                    $visit->tekanan_darah,
                    $visit->lila,
                    $visit->assessment_otomatis ?: $visit->diagnosis,
                    $visit->kategori_risiko,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportMonthlyPdf(Request $request): Response
    {
        $month = $request->input('bulan', now()->format('Y-m'));

        $visits = AntenatalVisit::query()
            ->with(['patient', 'bidan'])
            ->whereYear('tanggal_kunjungan', substr($month, 0, 4))
            ->whereMonth('tanggal_kunjungan', substr($month, 5, 2))
            ->latest('tanggal_kunjungan')
            ->get();

        return Pdf::loadView('pdf.monthly-report', [
            'month' => $month,
            'visits' => $visits,
        ])->download('laporan-anc-'.$month.'.pdf');
    }

    public function exportHighRiskPdf(): Response
    {
        $visits = AntenatalVisit::query()
            ->with(['patient', 'bidan', 'pregnancy'])
            ->where('kategori_risiko', 'tinggi')
            ->latest('tanggal_kunjungan')
            ->get();

        return Pdf::loadView('pdf.high-risk-patients', [
            'visits' => $visits,
        ])->download('pasien-risiko-tinggi.pdf');
    }

    public function patientSummary(Patient $patient): Response
    {
        $patient->load(['activePregnancy', 'latestVisit.bidan', 'schedules' => fn ($query) => $query->latest('tanggal_kunjungan')->take(10)]);

        return Pdf::loadView('pdf.patient-summary', ['patient' => $patient])
            ->download('ringkasan-pasien-'.$patient->id.'.pdf');
    }

    public function visitSummary(AntenatalVisit $visit): Response
    {
        return Pdf::loadView('pdf.visit-summary', [
            'visit' => $visit->load(['patient', 'pregnancy', 'bidan']),
        ])->download('hasil-pemeriksaan-anc-'.$visit->id.'.pdf');
    }

    public function soapSummary(AntenatalVisit $visit): Response
    {
        return Pdf::loadView('pdf.soap-summary', [
            'visit' => $visit->load(['patient', 'pregnancy', 'bidan']),
        ])->download('dokumen-soap-'.$visit->id.'.pdf');
    }

    public function scheduleSummary(Patient $patient): Response
    {
        return Pdf::loadView('pdf.schedule-summary', [
            'patient' => $patient->load(['schedules.bidan']),
        ])->download('jadwal-kontrol-'.$patient->id.'.pdf');
    }
}
