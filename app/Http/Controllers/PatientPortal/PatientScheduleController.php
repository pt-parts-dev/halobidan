<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientScheduleController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $patient = auth('patient')->user();
        $page = max(1, (int) $request->integer('page', 1));

        if ($request->expectsJson() || $request->ajax()) {
            $schedules = $patient->schedules()
                ->with('bidan')
                ->orderByDesc('tanggal_kunjungan')
                ->paginate(10, ['*'], 'page', $page);

            return response()->json([
                'schedules' => $schedules->map(function ($schedule) {
                    return [
                        'date' => $schedule->tanggal_kunjungan?->translatedFormat('d F Y') ?? '-',
                        'status' => ucfirst(str_replace('_', ' ', (string) $schedule->status)),
                        'time' => $schedule->jam_kunjungan ?: '-',
                        'midwife' => $schedule->bidan?->name ?: '-',
                        'note' => $schedule->keterangan ?: 'Belum ada keterangan tambahan.',
                    ];
                })->values(),
                'meta' => [
                    'current_page' => $schedules->currentPage(),
                    'next_page_url' => $schedules->nextPageUrl(),
                ],
            ]);
        }

        return view('patient.schedules.index', [
            'lazyInitial' => true,
        ]);
    }
}
