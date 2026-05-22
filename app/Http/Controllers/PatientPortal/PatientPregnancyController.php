<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\MidwifeServiceRegistration;
use App\Models\Pregnancy;
use Illuminate\View\View;

class PatientPregnancyController extends Controller
{
    public function index(): View
    {
        $patient = auth('patient')->user();

        return view('patient.pregnancies.index', [
            'pregnancies' => $patient->pregnancies()->latest()->paginate(10),
            'serviceRegistrations' => MidwifeServiceRegistration::query()
                ->with('midwife:id,name,no_hp')
                ->where('patient_id', $patient->id)
                ->latest('registered_at')
                ->paginate(10, ['*'], 'registrations_page')
                ->withQueryString(),
        ]);
    }

    public function show(Pregnancy $pregnancy): View
    {
        abort_unless($pregnancy->patient_id === auth('patient')->id(), 403);

        return view('patient.pregnancies.show', [
            'pregnancy' => $pregnancy->load('patient', 'antenatalVisits'),
        ]);
    }
}
