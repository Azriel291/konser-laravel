<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TiketKonser.com') — DB_KonserMusik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Sora', 'sans-serif'],
                    },
                    colors: {
                        tiket: {
                            blue: '#0064D2',
                            dark: '#004B9F',
                            yellow: '#FEDC00',
                            soft: '#EEF5FF',
                        },
                        nexora: {
                            primary: '#155EEF',
                            secondary: '#6941C6',
                            navy: '#0B1437',
                            bg: '#F7F9FC',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F7F9FC; color: #334155; }
        h1, h2, h3, h4, .font-display { font-family: 'Sora', sans-serif; letter-spacing: -0.02em; }
        .tiket-hero-bg {
            background: linear-gradient(135deg, #0064D2 0%, #155EEF 52%, #0B1437 100%);
        }
        .nexora-card {
            background: #FFFFFF;
            border: 1px solid #E4E7EC;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(11, 20, 55, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .nexora-card:hover {
            box-shadow: 0 12px 28px rgba(11, 20, 55, 0.08);
            border-color: #CBD5E1;
        }
    </style>
</head>
<body class="bg-[#F7F9FC] text-slate-700 min-h-screen flex flex-col antialiased">
    @php
        $auth = session('auth_user');
        $role = $auth['RoleUser'] ?? null;
    @endphp

    <nav class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 shadow-[0_2px_12px_rgba(11,20,55,0.04)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px] gap-4">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#0064D2] to-[#155EEF] flex items-center justify-center text-white shadow-md shadow-blue-600/20 group-hover:scale-105 transition">
                        <i class="bi bi-ticket-perforated-fill text-lg text-[#FEDC00]"></i>
                    </div>
                    <div>
                        <div class="font-display font-extrabold text-xl text-[#0B1437] leading-none flex items-baseline">
                            tiket<span class="text-[#0064D2]">konser</span><span class="text-[#FEDC00]">.</span>com
                        </div>
                        <p class="text-[11px] text-slate-400 font-medium mt-0.5 leading-none">Live Music &amp; Festival Pass</p>
                    </div>
                </a>

                {{-- Mobile Hamburger Button --}}
                <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                        class="md:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100">
                    <i class="bi bi-list text-xl"></i>
                </button>

                {{-- Navigation Links (Desktop) --}}
                <div class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('home') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-600 hover:bg-slate-100 hover:text-[#0B1437]' }}">
                        <i class="bi bi-house-door mr-1"></i>Beranda
                    </a>

                    <a href="{{ route('konser.library') }}"
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('konser.library') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-600 hover:bg-slate-100 hover:text-[#0B1437]' }}">
                        <i class="bi bi-music-note-list mr-1"></i>Konser
                    </a>

                    @if(in_array($role, ['PENONTON', 'ADMIN'], true))
                        <a href="{{ route('penonton.index') }}"
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('penonton.*') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-600 hover:bg-slate-100 hover:text-[#0B1437]' }}">
                            <i class="bi bi-ticket-detailed mr-1"></i>Portal Penonton
                        </a>
                    @endif

                    @if(in_array($role, ['CREW', 'ADMIN'], true))
                        <a href="{{ $role === 'ADMIN' ? route('dashboard') : route('crew.index') }}"
                           class="px-3.5 py-2 rounded-full bg-slate-900 text-white hover:bg-[#0064D2] transition shadow-sm">
                            <i class="bi bi-speedometer2 mr-1"></i>{{ $role === 'ADMIN' ? 'Admin Panel' : 'Crew Gate' }}
                        </a>
                    @endif

                    @if($auth)
                        <div class="flex items-center gap-2.5 ml-2 pl-3 border-l border-slate-200">
                            <div class="hidden md:flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-[#EEF5FF] text-[#0064D2] font-display font-bold text-xs flex items-center justify-center border border-blue-100">
                                    {{ strtoupper(substr($auth['NamaLengkap'], 0, 1)) }}
                                </div>
                                <div class="leading-tight">
                                    <p class="text-xs font-bold text-[#0B1437]">{{ $auth['NamaLengkap'] }}</p>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#0064D2]">{{ $role }}</span>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition">
                                    <i class="bi bi-box-arrow-right mr-1"></i>Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2 ml-2 pl-3 border-l border-slate-200">
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-[#0064D2] hover:bg-[#EEF5FF] text-xs sm:text-sm font-bold transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-[#0064D2] hover:bg-[#004B9F] text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition">
                                Daftar
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-700 hover:bg-slate-100' }}">
                <i class="bi bi-house-door mr-1.5"></i>Beranda
            </a>
            <a href="{{ route('konser.library') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('konser.library') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-700 hover:bg-slate-100' }}">
                <i class="bi bi-music-note-list mr-1.5"></i>Konser
            </a>
            @if(in_array($role, ['PENONTON', 'ADMIN'], true))
                <a href="{{ route('penonton.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('penonton.*') ? 'bg-[#EEF5FF] text-[#0064D2]' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i class="bi bi-ticket-detailed mr-1.5"></i>Portal Penonton
                </a>
            @endif
            @if(in_array($role, ['CREW', 'ADMIN'], true))
                <a href="{{ $role === 'ADMIN' ? route('dashboard') : route('crew.index') }}" class="block px-3 py-2 rounded-lg bg-slate-900 text-white">
                    <i class="bi bi-speedometer2 mr-1.5"></i>{{ $role === 'ADMIN' ? 'Admin Panel' : 'Crew Gate' }}
                </a>
            @endif
            @if($auth)
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-600">{{ $auth['NamaLengkap'] }} (<strong>{{ $role }}</strong>)</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Logout</button>
                    </form>
                </div>
            @else
                <div class="pt-2 border-t border-slate-100 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg bg-[#0064D2] text-white text-xs font-bold">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-lg border border-slate-200 text-slate-700 text-xs font-bold">Daftar</a>
                </div>
            @endif
        </div>
    </nav>

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1">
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

    <footer class="mt-12 bg-[#0B1437] text-slate-300 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#0064D2] flex items-center justify-center">
                    <i class="bi bi-ticket-perforated-fill text-[#FEDC00] text-sm"></i>
                </div>
                <div>
                    <span class="font-display font-bold text-white text-sm">tiketkonser<span class="text-[#FEDC00]">.</span>com</span>
                    <p class="text-[11px] text-slate-400">Basis Data Lanjut (<code>DB_KonserMusik</code>)</p>
                </div>
            </div>
            <p class="text-xs text-slate-400 text-center md:text-right">
                Tim: <strong class="text-slate-200">Jason M.S (2572020)</strong>, <strong class="text-slate-200">Kenneth A.H (2572013)</strong>, <strong class="text-slate-200">Azriel P.J.H (2572010)</strong>
            </p>
        </div>
    </footer>

    <div id="copyToast" class="fixed bottom-5 right-5 hidden bg-[#0B1437] text-white text-sm px-4 py-2.5 rounded-xl shadow-xl z-50 border border-slate-700">
        Kode berhasil disalin!
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0B1437]/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 max-w-sm w-full p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-lg">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <h3 class="font-display font-bold text-[#0B1437]">Konfirmasi Hapus</h3>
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
