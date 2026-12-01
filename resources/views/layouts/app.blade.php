<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DB_KonserMusik') — Manajemen Konser Musik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <!-- Top Navbar -->
    <nav class="bg-slate-900 text-white shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500 flex items-center justify-center font-bold text-white shadow">
                        KM
                    </div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-tight">DB_KonserMusik</a>
                        <p class="text-[11px] text-slate-400 leading-none">SQL Server • Laravel Control Panel</p>
                    </div>
                </div>
                <div class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('penonton.index') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('penonton.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Penonton
                    </a>
                    <a href="{{ route('admin.index') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Admin &amp; Gate
                    </a>
                    <a href="{{ route('master.index') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('master.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        Master Data
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1">
        <!-- Flash Alerts (SP Output / Validation) -->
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
        DB_KonserMusik • Terhubung ke Microsoft SQL Server (<code>localhost\SQLEXPRESS01</code>) • Laravel {{ app()->version() }}
    </footer>

    <!-- Copy Toast -->
    <div id="copyToast" class="fixed bottom-5 right-5 hidden bg-slate-900 text-white text-sm px-4 py-2.5 rounded-lg shadow-lg z-50">
        Kode berhasil disalin!
    </div>

    <script>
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
