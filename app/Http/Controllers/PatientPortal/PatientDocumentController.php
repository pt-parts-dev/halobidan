<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\AntenatalVisit;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PatientDocumentController extends Controller
{
    public function index(): View
    {
        $patient = auth('patient')->user();

        return view('patient.documents.index', [
            'patient' => $patient,
            'visits' => $patient->antenatalVisits()->latest('tanggal_kunjungan')->take(10)->get(),
        ]);
    }

    public function patientSummary(): Response
    {
        $patient = auth('patient')->user()?->load('activePregnancy');
        abort_if(! $patient, 403);

        return Pdf::loadView('pdf.patient-summary', ['patient' => $patient])->download('ringkasan-pasien.pdf');
    }

    public function visitSummary(AntenatalVisit $visit): Response
    {
        abort_unless($visit->patient_id === auth('patient')->id(), 403);

        return Pdf::loadView('pdf.visit-summary', ['visit' => $visit->load('patient', 'pregnancy', 'bidan')])
            ->download('hasil-anc-'.$visit->id.'.pdf');
    }
}
