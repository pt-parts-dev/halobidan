<x-layouts.app title="Edukasi Kehamilan" heading="Edukasi Kehamilan" eyebrow="Artikel Edukasi" description="Bacaan terkurasi dari bidan tentang nutrisi, tanda bahaya, ANC, dan persiapan persalinan.">
    <form method="GET" class="mb-6 rounded-[2rem] bg-white p-5 shadow-sm ring-1 ring-slate-200">
        <div class="grid gap-4 md:grid-cols-[1fr,auto]">
            <select name="kategori" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-rose-300 focus:outline-none">
                <option value="">Semua kategori</option>
                @foreach (['nutrisi ibu hamil', 'tanda bahaya kehamilan', 'ANC', 'persiapan persalinan', 'tablet Fe', 'gaya hidup sehat', 'perawatan kehamilan'] as $kategori)
                    <option value="{{ $kategori }}" @selected($selectedCategory === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
            <button type="submit" class="patient-action-btn is-solid">Filter</button>
        </div>
    </form>

    <div class="grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
        @forelse ($articles as $article)
            <article class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-500">{{ $article->kategori }}</p>
                <h3 class="mt-3 text-lg font-semibold text-slate-950">{{ $article->judul }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $article->ringkasan }}</p>
                <div class="mt-5 flex items-center justify-between">
                    <span class="text-xs text-slate-400">{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                    <a href="{{ route('patient.education.show', $article->slug) }}" class="patient-action-btn">Baca detail</a>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] bg-white p-6 text-sm text-slate-600 shadow-sm ring-1 ring-slate-200">Belum ada artikel edukasi yang dipublikasikan.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $articles->links() }}</div>
</x-layouts.app>
