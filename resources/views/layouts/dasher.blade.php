<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') — TiketKonser Dasher</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Public+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Public Sans', 'Inter', sans-serif; background-color: #F8FAFC; color: #1E293B; }
        .dasher-gradient-banner {
            background: linear-gradient(135deg, #EEF5FF 0%, #F3E8FF 55%, #FEF9C3 100%);
            border: 1px solid #E2E8F0;
        }
        .dasher-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 min-h-screen flex antialiased">
    @php
        $auth = session('auth_user');
        $role = $auth['RoleUser'] ?? null;
    @endphp

    {{-- Dasher Vertical Sidebar --}}
    <aside id="dasherSidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
        {{-- Brand --}}
        <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between">
            <a href="{{ $role === 'ADMIN' ? route('dashboard') : route('crew.index') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0064D2] to-[#155EEF] flex items-center justify-center shadow-sm">
                    <i class="bi bi-ticket-perforated-fill text-[#FEDC00] text-base"></i>
                </div>
                <div>
                    <span class="font-extrabold text-base text-slate-900 tracking-tight leading-none block">
                        tiket<span class="text-[#0064D2]">konser</span><span class="text-[#FEDC00]">.</span>com
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Dasher Panel</span>
                </div>
            </a>
            <button type="button" onclick="toggleDasherSidebar()" class="lg:hidden text-slate-400 hover:text-slate-700">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm font-medium">
            @if($role === 'ADMIN')
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Overview</p>
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-[#EEF5FF] text-[#0064D2] font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="bi bi-grid-1x2-fill text-base"></i> Dashboard
                    </a>
                </div>
            @endif

            <div>
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Operasional</p>
                <div class="space-y-1">
                    @if($role === 'ADMIN')
                        <a href="{{ route('admin.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.*') ? 'bg-[#EEF5FF] text-[#0064D2] font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="bi bi-patch-check-fill text-base"></i> Verifikasi &amp; Gate
                        </a>
                    @endif
                    @if(in_array($role, ['CREW', 'ADMIN'], true))
                        <a href="{{ route('crew.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('crew.*') ? 'bg-[#EEF5FF] text-[#0064D2] font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            <i class="bi bi-qr-code-scan text-base"></i> Crew Gate &amp; Venue
                        </a>
                    @endif
                </div>
            </div>

            @if($role === 'ADMIN')
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Database</p>
                    <a href="{{ route('master.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('master.*') ? 'bg-[#EEF5FF] text-[#0064D2] font-bold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="bi bi-database-fill-gear text-base"></i> Master Data (9 Tabel)
                    </a>
                </div>
            @endif

            <div>
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Halaman Publik</p>
                <div class="space-y-1">
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                        <i class="bi bi-globe2 text-base"></i> Beranda TiketKonser
                    </a>
                    @if(in_array($role, ['PENONTON', 'ADMIN'], true))
                        <a href="{{ route('penonton.index') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                            <i class="bi bi-ticket-detailed text-base"></i> Portal Penonton
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        {{-- Sidebar Footer User Card --}}
        @if($auth)
            <div class="p-3 border-t border-slate-100">
                <div class="bg-slate-50 rounded-xl p-3 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#0064D2] text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($auth['NamaLengkap'], 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $auth['NamaLengkap'] }}</p>
                            <p class="text-[10px] font-bold uppercase text-[#0064D2]">{{ $role }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Logout" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                            <i class="bi bi-box-arrow-right text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </aside>

    {{-- Mobile Backdrop --}}
    <div id="dasherBackdrop" onclick="toggleDasherSidebar()" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden"></div>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">
        {{-- Dasher Topbar --}}
        <header class="h-16 bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-20 px-4 sm:px-6 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleDasherSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="bi bi-list text-xl"></i>
                </button>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900 leading-tight">@yield('title', 'Dashboard')</h2>
                    <p class="text-[11px] text-slate-400 hidden sm:block">DB_KonserMusik • Panel Manajemen</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    <i class="bi bi-box-arrow-up-right mr-1"></i>Lihat Situs
                </a>
                @if($auth)
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-semibold transition">
                            Logout
                        </button>
                    </form>
                @endif
            </div>
        </header>

        {{-- Page Body --}}
        <main class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex items-start justify-between gap-3 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-600 text-white text-xs font-bold"><i class="bi bi-check-lg"></i></span>
                        <div>
                            <p class="text-sm font-bold text-emerald-900">Berhasil</p>
                            <p class="text-sm text-emerald-800">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-sm font-bold"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 p-4 flex items-start justify-between gap-3 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-rose-600 text-white text-xs font-bold"><i class="bi bi-exclamation-lg"></i></span>
                        <div>
                            <p class="text-sm font-bold text-rose-900">Peringatan / Gagal</p>
                            <p class="text-sm text-rose-800">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-sm font-bold"><i class="bi bi-x-lg"></i></button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-2xl bg-amber-50 border border-amber-200 p-4 shadow-sm">
                    <p class="text-sm font-bold text-amber-900 mb-1"><i class="bi bi-exclamation-triangle-fill mr-1.5"></i>Validasi Input:</p>
                    <ul class="list-disc list-inside text-sm text-amber-800 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white px-6 py-3.5 text-center sm:text-left text-xs text-slate-400 flex flex-col sm:flex-row justify-between gap-2">
            <span><strong>TiketKonser.com</strong> • Dasher Admin Panel</span>
            <span>Tim: Jason M.S (2572020), Kenneth A.H (2572013), Azriel P.J.H (2572010)</span>
        </footer>
    </div>

    <div id="copyToast" class="fixed bottom-5 right-5 hidden bg-slate-900 text-white text-sm px-4 py-2.5 rounded-xl shadow-xl z-50">
        Kode berhasil disalin!
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-sm w-full p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-lg">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900">Konfirmasi Hapus</h3>
                    <p id="deleteModalMessage" class="text-xs text-slate-500">Apakah Anda yakin ingin menghapus data ini?</p>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-5">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                    Batal
                </button>
                <button type="button" id="confirmDeleteBtn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleDasherSidebar() {
            document.getElementById('dasherSidebar').classList.toggle('-translate-x-full');
            document.getElementById('dasherBackdrop').classList.toggle('hidden');
        }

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
