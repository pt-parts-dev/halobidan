<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\MidwifeServiceRegistration;
use Illuminate\View\View;

class PatientExaminationController extends Controller
{
    public function index(): View
    {
        $patient = auth('patient')->user();

        return view('patient.examinations.index', [
            'serviceRegistrations' => MidwifeServiceRegistration::query()
                ->with('midwife:id,name,no_hp')
                ->where('patient_id', $patient->id)
                ->latest('registered_at')
                ->paginate(10)
                ->withQueryString(),
        ]);
    }
}
