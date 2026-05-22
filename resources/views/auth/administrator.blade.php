<x-layouts.guest title="Panel Administrator">
    <div class="min-h-screen bg-[#fff7fa] px-4 py-6 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-6xl space-y-5">
            <div id="ajax-alert" class="hidden rounded-xl border px-4 py-3 text-sm"></div>

            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 shadow-sm">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Panel Administrator</h1>
                    <p class="text-sm text-slate-500">Kelola data user dan patient.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-lg bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">{{ $currentUser->name }} ({{ $currentUser->roleLabel() }})</span>
                    <form action="{{ route('administrator.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-900">Logout</button>
                    </form>
                </div>
            </div>

            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('administrator'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first('administrator') }}
                </div>
            @endif

            <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                <h2 class="mb-3 text-lg font-semibold text-slate-800">Data User</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-600">
                                <th class="px-2 py-2">ID</th>
                                <th class="px-2 py-2">Nama</th>
                                <th class="px-2 py-2">Username</th>
                                <th class="px-2 py-2">Email</th>
                                <th class="px-2 py-2">Role</th>
                                <th class="px-2 py-2">Status User</th>
                                <th class="px-2 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="admin-users-tbody">
                            @forelse ($users as $user)
                                <tr class="border-b border-slate-100 align-top" data-user-row data-user-id="{{ $user->id }}">
                                    <td class="px-2 py-2 text-slate-700">{{ $user->id }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $user->name }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $user->username ?: '-' }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $user->email }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $user->roleLabel() }}</td>
                                    <td class="px-2 py-2">
                                        @if ($user->email_verified_at)
                                            <span data-user-status-badge class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span data-user-status-badge class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                Menunggu Verifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2">
                                        <form action="{{ route('administrator.users.destroy', $user) }}" method="POST" class="js-delete-form" data-confirm="Hapus user ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="js-delete-button rounded-md bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-2 py-5 text-center text-slate-500">Belum ada data user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $users->links() }}</div>
            </div>

            <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
                <h2 class="mb-3 text-lg font-semibold text-slate-800">Data Patient</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[920px] border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-600">
                                <th class="px-2 py-2">ID</th>
                                <th class="px-2 py-2">Nama Lengkap</th>
                                <th class="px-2 py-2">NIK</th>
                                <th class="px-2 py-2">No. RM</th>
                                <th class="px-2 py-2">Provider Login</th>
                                <th class="px-2 py-2">Email Login</th>
                                <th class="px-2 py-2">Status Login</th>
                                <th class="px-2 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($patients as $patient)
                                <tr class="border-b border-slate-100 align-top">
                                    <td class="px-2 py-2 text-slate-700">{{ $patient->id }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $patient->nama_lengkap }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $patient->nik ?: '-' }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $patient->no_rekam_medis ?: '-' }}</td>
                                    <td class="px-2 py-2 text-slate-700">
                                        @if ($patient->google_email)
                                            Google
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-2 py-2 text-slate-700">{{ $patient->google_email ?: '-' }}</td>
                                    <td class="px-2 py-2">
                                        @if ($patient->google_email && $patient->email_verified_at)
                                            <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aktif</span>
                                        @elseif ($patient->google_email)
                                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum Verifikasi</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum Login</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2">
                                        <form action="{{ route('administrator.patients.destroy', $patient) }}" method="POST" class="js-delete-form" data-confirm="Hapus patient ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="js-delete-button rounded-md bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-2 py-5 text-center text-slate-500">Belum ada data patient.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $patients->links() }}</div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const alertBox = document.getElementById('ajax-alert');
            const usersTbody = document.getElementById('admin-users-tbody');
            const statusEndpoint = @json(route('administrator.users.statuses'));
            const usersSnapshotEndpoint = @json(route('administrator.users.snapshot'));
            let statusPollTimer = null;
            let usersPollTimer = null;
            let csrfRefreshing = false;

            function showAlert(message, isError = false) {
                if (!alertBox) return;
                alertBox.textContent = message;
                alertBox.classList.remove('hidden', 'border-emerald-200', 'bg-emerald-50', 'text-emerald-700', 'border-rose-200', 'bg-rose-50', 'text-rose-700');
                if (isError) {
                    alertBox.classList.add('border-rose-200', 'bg-rose-50', 'text-rose-700');
                } else {
                    alertBox.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
                }
            }

            function bindDeleteForm(form) {
                if (!form || form.dataset.boundDelete === '1') return;
                form.dataset.boundDelete = '1';
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();

                    const message = form.dataset.confirm || 'Yakin hapus data ini?';
                    if (!window.confirm(message)) {
                        return;
                    }

                    const submitButton = form.querySelector('.js-delete-button');
                    const row = form.closest('tr');
                    const tokenInput = form.querySelector('input[name="_token"]');
                    const methodInput = form.querySelector('input[name="_method"]');

                    if (!tokenInput || !methodInput || methodInput.value !== 'DELETE') {
                        showAlert('Permintaan tidak valid.', true);
                        return;
                    }

                    if (submitButton) {
                        submitButton.disabled = true;
                        submitButton.classList.add('opacity-60', 'cursor-not-allowed');
                    }

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                            },
                            body: new URLSearchParams({
                                _token: tokenInput.value,
                                _method: 'DELETE',
                            }),
                        });

                        const data = await response.json().catch(() => ({}));
                        if (!response.ok) {
                            if (response.status === 419) {
                                if (csrfRefreshing) return;
                                csrfRefreshing = true;
                                showAlert('Sesi keamanan kedaluwarsa. Halaman akan dimuat ulang...', true);
                                window.setTimeout(() => {
                                    const nextUrl = new URL(window.location.href);
                                    nextUrl.searchParams.set('csrf_retry', '1');
                                    window.location.assign(nextUrl.toString());
                                }, 700);
                                return;
                            }
                            showAlert(data.message || 'Gagal menghapus data.', true);
                            return;
                        }

                        if (row) {
                            row.remove();
                        }
                        showAlert(data.message || 'Data berhasil dihapus.');
                    } catch (error) {
                        showAlert('Terjadi kesalahan jaringan. Coba lagi.', true);
                    } finally {
                        if (submitButton) {
                            submitButton.disabled = false;
                            submitButton.classList.remove('opacity-60', 'cursor-not-allowed');
                        }
                    }
                });
            }

            function bindDeleteForms(root = document) {
                root.querySelectorAll('.js-delete-form').forEach((form) => bindDeleteForm(form));
            }

            bindDeleteForms();

            function applyStatusBadge(badge, isVerified, statusLabel) {
                if (!badge) return;
                badge.textContent = statusLabel || (isVerified ? 'Aktif' : 'Menunggu Verifikasi');
                badge.classList.remove('bg-emerald-100', 'text-emerald-700', 'bg-amber-100', 'text-amber-700');
                if (isVerified) {
                    badge.classList.add('bg-emerald-100', 'text-emerald-700');
                } else {
                    badge.classList.add('bg-amber-100', 'text-amber-700');
                }
            }

            async function refreshUserStatuses() {
                const userRows = document.querySelectorAll('[data-user-row]');
                if (!userRows.length) return;
                const ids = Array.from(userRows)
                    .map((row) => row.dataset.userId)
                    .filter(Boolean)
                    .join(',');

                if (!ids) return;

                try {
                    const response = await fetch(`${statusEndpoint}?ids=${encodeURIComponent(ids)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) return;
                    const payload = await response.json().catch(() => ({}));
                    const users = Array.isArray(payload.users) ? payload.users : [];

                    users.forEach((user) => {
                        const row = document.querySelector(`[data-user-row][data-user-id="${user.id}"]`);
                        const badge = row?.querySelector('[data-user-status-badge]');
                        applyStatusBadge(badge, !!user.is_verified, user.status_label);
                    });
                } catch (error) {
                    // Silent fail to keep UX clean; polling will retry.
                }
            }

            function buildStatusBadge(isVerified, label) {
                const badgeClass = isVerified
                    ? 'inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700'
                    : 'inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700';
                const text = label || (isVerified ? 'Aktif' : 'Menunggu Verifikasi');
                return `<span data-user-status-badge class="${badgeClass}">${text}</span>`;
            }

            function buildUserRow(user) {
                return `
                    <tr class="border-b border-slate-100 align-top" data-user-row data-user-id="${user.id}">
                        <td class="px-2 py-2 text-slate-700">${user.id}</td>
                        <td class="px-2 py-2 text-slate-700">${user.name ?? '-'}</td>
                        <td class="px-2 py-2 text-slate-700">${user.username ?? '-'}</td>
                        <td class="px-2 py-2 text-slate-700">${user.email ?? '-'}</td>
                        <td class="px-2 py-2 text-slate-700">${user.role_label ?? '-'}</td>
                        <td class="px-2 py-2">${buildStatusBadge(!!user.is_verified, user.status_label)}</td>
                        <td class="px-2 py-2">
                            <form action="${user.delete_url}" method="POST" class="js-delete-form" data-confirm="Hapus user ini?">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="js-delete-button rounded-md bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Hapus</button>
                            </form>
                        </td>
                    </tr>
                `;
            }

            async function refreshUsersTable() {
                if (!usersTbody) return;
                try {
                    const response = await fetch(usersSnapshotEndpoint, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) return;
                    const payload = await response.json().catch(() => ({}));
                    const users = Array.isArray(payload.users) ? payload.users : [];
                    if (!users.length) return;

                    const currentIds = Array.from(usersTbody.querySelectorAll('[data-user-row]'))
                        .map((row) => row.dataset.userId)
                        .join(',');
                    const nextIds = users.map((user) => String(user.id)).join(',');
                    if (currentIds === nextIds) {
                        return;
                    }

                    usersTbody.innerHTML = users.map((user) => buildUserRow(user)).join('');
                    bindDeleteForms(usersTbody);
                } catch (error) {
                    // Silent fail; polling will retry.
                }
            }

            refreshUsersTable();
            refreshUserStatuses();
            usersPollTimer = window.setInterval(refreshUsersTable, 10000);
            statusPollTimer = window.setInterval(refreshUserStatuses, 10000);
            window.addEventListener('beforeunload', () => {
                if (usersPollTimer) {
                    window.clearInterval(usersPollTimer);
                }
                if (statusPollTimer) {
                    window.clearInterval(statusPollTimer);
                }
            });

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('csrf_retry') === '1') {
                showAlert('Sesi berhasil diperbarui. Silakan ulangi aksi hapus.', false);
                const cleanUrl = new URL(window.location.href);
                cleanUrl.searchParams.delete('csrf_retry');
                window.history.replaceState({}, document.title, cleanUrl.toString());
            }
        })();
    </script>
</x-layouts.guest>
