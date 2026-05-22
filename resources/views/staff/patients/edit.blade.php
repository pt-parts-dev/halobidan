<x-layouts.staff
    title="Edit Pasien"
    heading="Perbarui Data Pasien"
    description="Ubah identitas ibu hamil dan data kehamilan aktif tanpa mengubah riwayat pemeriksaan yang sudah tersimpan."
>
    @include('staff.patients._form', [
        'action' => route('staff.patients.update', $patient),
        'method' => 'PUT',
        'cancelRoute' => route('staff.patients.show', $patient),
    ])
</x-layouts.staff>
