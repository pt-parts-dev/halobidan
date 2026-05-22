<x-layouts.staff
    title="Tambah Pasien"
    heading="Tambah Pasien Ibu Hamil"
    description="Isi identitas ibu, data kehamilan aktif, dan sistem akan menghitung umur, HTP, serta usia kehamilan otomatis."
>
    @include('staff.patients._form', [
        'action' => route('staff.patients.store'),
        'method' => 'POST',
        'cancelRoute' => route('staff.patients.index'),
    ])
</x-layouts.staff>
