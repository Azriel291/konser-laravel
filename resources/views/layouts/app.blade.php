<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TiketKonser.com') — DB_KonserMusik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    @php
        $auth = session('auth_user');
        $role = $auth['RoleUser'] ?? null;
    @endphp
    <nav class="bg-slate-900 text-white shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500 flex items-center justify-center font-bold text-white shadow">
                        TK
                    </div>
                    <div>
                        <a href="{{ route('home') }}" class="font-bold text-lg tracking-tight">TiketKonser.com</a>
                        <p class="text-[11px] text-slate-400 leading-none">DB_KonserMusik • Basis Data Lanjut</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-1 sm:gap-2 text-xs sm:text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Beranda
                    </a>

                    @if($role === 'ADMIN')
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Dashboard
                        </a>
                    @endif

                    @if(in_array($role, ['PENONTON', 'ADMIN'], true))
                        <a href="{{ route('penonton.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('penonton.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Portal Penonton
                        </a>
                    @endif

                    @if(in_array($role, ['CREW', 'ADMIN'], true))
                        <a href="{{ route('crew.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('crew.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Crew Gate
                        </a>
                    @endif

                    @if($role === 'ADMIN')
                        <a href="{{ route('admin.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Verifikasi
                        </a>
                        <a href="{{ route('master.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('master.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            Master Data
                        </a>
                    @endif

                    @if($auth)
                        <div class="flex items-center gap-2 ml-2 pl-2 border-l border-slate-700">
                            <span class="hidden md:inline text-xs text-slate-300">
                                {{ $auth['NamaLengkap'] }}
                                <span class="ml-1 px-1.5 py-0.5 rounded bg-indigo-500/30 text-indigo-200 font-semibold">{{ $role }}</span>
                            </span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2 ml-2 pl-2 border-l border-slate-700">
                            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold">
                                Register
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1">
        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-start justify-between gap-3 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-600 text-white text-xs font-bold">✓</span>
                    <div>
                        <p class="text-sm font-semibold text-emerald-900">Berhasil</p>
                        <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                    </div>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-sm font-bold">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 flex items-start justify-between gap-3 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-rose-600 text-white text-xs font-bold">!</span>
                    <div>
                        <p class="text-sm font-semibold text-rose-900">Peringatan / Gagal</p>
                        <p class="text-sm text-rose-800">{{ session('error') }}</p>
                    </div>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-sm font-bold">✕</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 p-4 shadow-sm">
                <p class="text-sm font-semibold text-amber-900 mb-1">Validasi Input:</p>
                <ul class="list-disc list-inside text-sm text-amber-800 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-500">
        <strong>TiketKonser.com</strong> • Basis Data Lanjut (<code>DB_KonserMusik</code>) • Tim: Jason M.S (2572020), Kenneth A.H (2572013), Azriel P.J.H (2572010)
    </footer>

    <div id="copyToast" class="fixed bottom-5 right-5 hidden bg-slate-900 text-white text-sm px-4 py-2.5 rounded-lg shadow-lg z-50">
        Kode berhasil disalin!
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-sm w-full p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-lg">!</div>
                <div>
                    <h3 class="font-bold text-slate-900">Konfirmasi Hapus</h3>
                    <p id="deleteModalMessage" class="text-xs text-slate-500">Apakah Anda yakin ingin menghapus data ini?</p>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button type="button" id="confirmDeleteBtn" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let pendingDeleteForm = null;

        function openDeleteModal(event, form, message) {
            event.preventDefault();
            pendingDeleteForm = form;
            document.getElementById('deleteModalMessage').textContent = message || 'Apakah Anda yakin ingin menghapus data ini?';
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            return false;
        }

        function closeDeleteModal() {
            pendingDeleteForm = null;
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (pendingDeleteForm) {
                const formToSubmit = pendingDeleteForm;
                closeDeleteModal();
                formToSubmit.submit();
            }
        });

        function copyText(text) {
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('copyToast');
                toast.textContent = 'Disalin: ' + text;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 2000);
            });
        }
    </script>
</body>
</html>
