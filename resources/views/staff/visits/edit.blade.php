<x-layouts.staff
    title="Edit Pemeriksaan ANC"
    heading="Edit Pemeriksaan ANC"
    description="Perbarui hasil pemeriksaan tanpa mengubah identitas pasien dan kehamilan aktif."
>
    <style>
        .siria-visit-edit-hero {
            margin-bottom: 1.5rem;
            border-radius: 1.75rem;
            background: linear-gradient(135deg, rgba(255,255,255,.98), rgba(239,246,255,.98));
            border: 1px solid rgba(226,232,240,.9);
            box-shadow: 0 10px 30px rgba(15,23,42,.06);
            padding: 1.5rem;
        }
        .siria-visit-edit-breadcrumb {
            color: #3b82c4;
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .siria-visit-edit-title {
            margin-top: .6rem;
            color: #0f172a;
            font-size: clamp(1.55rem, 2vw, 2rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }
        .siria-visit-edit-text {
            margin-top: .7rem;
            color: #64748b;
            font-size: .95rem;
            line-height: 1.7;
        }
    </style>

    <section class="siria-visit-edit-hero">
        <div class="siria-visit-edit-breadcrumb">{{ auth()->user()?->name ?? 'Bidan' }} / Riwayat Kunjungan / Edit Pemeriksaan ANC</div>
        <h2 class="siria-visit-edit-title">{{ $patient->nama_lengkap }}</h2>
        <p class="siria-visit-edit-text">Pemeriksaan {{ optional($visit->tanggal_kunjungan)->translatedFormat('d M Y') }} sedang diperbarui. Perubahan akan langsung memengaruhi hasil pemeriksaan dan klasifikasi risiko terbaru.</p>
    </section>

    @include('staff.visits._form', [
        'action' => route('staff.visits.update', $visit),
        'method' => 'PUT',
        'cancelRoute' => route('staff.visits.show', $visit),
    ])
</x-layouts.staff>
