<x-layouts.staff
    title="Pemeriksaan ANC"
    heading=""
    description=""
>
    <style>
        .siria-topbar,
        .siria-topbar--global {
            display: none !important;
        }
    </style>

    @include('staff.visits._form', [
        'action' => route('staff.visits.store', $patient),
        'method' => 'POST',
        'cancelRoute' => route('staff.patients.show', $patient),
    ])
</x-layouts.staff>
