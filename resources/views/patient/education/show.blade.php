<x-layouts.app title="{{ $article->judul }}" heading="{{ $article->judul }}" eyebrow="Edukasi Kehamilan" :description="$article->ringkasan">
    <article class="mx-auto max-w-4xl rounded-[2rem] bg-white p-8 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-wrap items-center gap-3">
            <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">{{ $article->kategori }}</span>
            <span class="text-xs text-slate-400">{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
        </div>
        <div class="prose mt-6 max-w-none prose-slate">
            {!! nl2br(e($article->isi)) !!}
        </div>
    </article>
</x-layouts.app>
