<x-layouts.guest title="Login Bidan Administrator">
    <div class="min-h-screen bg-[#fff7fa] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md rounded-3xl bg-white p-6 shadow-[0_20px_55px_rgba(244,114,182,0.14)] sm:p-8">
            <div class="mb-6 text-center">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Halo Bidan" class="mx-auto h-20 w-20 object-contain">
                <h1 class="mt-4 text-4xl font-bold tracking-[-0.03em] text-rose-600">Administrator</h1>
                <p class="mt-3 text-sm leading-6 text-slate-600">Login khusus bidan/administrator.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm leading-6 text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" value="staff">
                <input type="hidden" name="from_administrator" value="1">

                <div>
                    <label for="identifier" class="mb-2 block text-sm font-medium text-slate-700">User</label>
                    <input
                        id="identifier"
                        name="identifier"
                        type="text"
                        value="{{ old('identifier', 'admin') }}"
                        class="w-full rounded-2xl border border-rose-200 px-4 py-3 text-slate-800 outline-none transition focus:border-rose-400 focus:ring-4 focus:ring-rose-100"
                    >
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        value="admin1234"
                        class="w-full rounded-2xl border border-rose-200 px-4 py-3 text-slate-800 outline-none transition focus:border-rose-400 focus:ring-4 focus:ring-rose-100"
                    >
                </div>

                <button type="submit" class="mt-2 inline-flex w-full items-center justify-center rounded-2xl bg-rose-600 px-4 py-3 text-base font-semibold text-white transition hover:bg-rose-700">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</x-layouts.guest>
