<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'iRentHub — Sistem Informasi Penyewaan iPhone')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFC] text-zinc-900 font-sans antialiased pb-24 lg:pb-0">

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full px-4 sm:px-0">
        @if (session('success'))
            <div class="pointer-events-auto flex items-center justify-between gap-3 px-4 py-3 rounded-2xl border shadow-xl text-xs sm:text-sm font-medium bg-zinc-900 text-white border-emerald-500/40">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 text-xs font-bold">✕</button>
            </div>
        @endif
        @if (session('error'))
            <div class="pointer-events-auto flex items-center justify-between gap-3 px-4 py-3 rounded-2xl border shadow-xl text-xs sm:text-sm font-medium bg-rose-600 text-white border-rose-400/40">
                <span>{{ session('error') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 text-xs font-bold">✕</button>
            </div>
        @endif
    </div>

    <!-- Custom Confirm Delete Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-zinc-950/60 backdrop-blur-sm p-4">
        <div class="bg-white border border-zinc-200 rounded-3xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-zinc-900">Hapus Data Ini?</h3>
            <p id="confirm-message" class="text-sm text-zinc-500 mt-1.5">Tindakan ini akan menghapus data secara permanen.</p>
            <div class="flex items-center justify-end gap-2.5 mt-6">
                <button type="button" onclick="closeConfirmModal()" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200 text-zinc-700">Batal</button>
                <form id="confirm-delete-form" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Return Unit Modal -->
    <div id="return-modal" class="fixed inset-0 z-40 hidden items-center justify-center bg-zinc-950/60 backdrop-blur-sm p-4">
        <div class="bg-white border border-zinc-200 rounded-3xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between pb-4 border-b border-zinc-100">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600">Pengembalian Unit</span>
                    <h3 id="return-modal-title" class="text-xl font-bold tracking-tight mt-1">Selesaikan Transaksi</h3>
                </div>
                <button type="button" onclick="closeReturnModal()" class="p-2 rounded-xl text-zinc-400 hover:bg-zinc-100">✕</button>
            </div>
            <form id="return-form" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div id="return-info" class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200 text-xs space-y-1"></div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Denda Keterlambatan / Kerusakan (Rp)</label>
                    <input type="number" name="late_fee" id="return-late-fee" min="0" value="0" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Kondisi Unit Saat Kembali</label>
                    <select name="return_condition" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                        <option value="tersedia">Mulus & Normal (Kembalikan ke Stok Tersedia)</option>
                        <option value="perawatan">Perlu Pengecekan / Perawatan</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2.5 pt-3 border-t border-zinc-100">
                    <button type="button" onclick="closeReturnModal()" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white">Konfirmasi Unit Kembali</button>
                </div>
            </form>
        </div>
    </div>

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Desktop Sidebar -->
        <aside class="hidden lg:flex lg:flex-col lg:w-72 lg:fixed lg:inset-y-0 border-r border-zinc-200/80 bg-white/90 backdrop-blur-xl z-30">
            <div class="flex items-center px-6 h-20 border-b border-zinc-200/70 gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-zinc-900 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md">iR</div>
                <div>
                    <span class="font-extrabold text-lg tracking-tight">iRent<span class="text-indigo-600">Pro</span></span>
                    <p class="text-xs text-zinc-500">iPhone Rental Studio</p>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400 mb-2">Overview</p>
                    <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                        <span>Dashboard</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-400 mb-2">4 Modul CRUD</p>
                    <div class="space-y-1.5">
                        <a href="{{ route('iphone-models.index') }}" class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-sm font-semibold transition {{ request()->routeIs('iphone-models.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                            <span>Model & Tarif</span>
                        </a>
                        <a href="{{ route('iphone-units.index') }}" class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-sm font-semibold transition {{ request()->routeIs('iphone-units.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                            <span>Unit iPhone</span>
                        </a>
                        <a href="{{ route('renters.index') }}" class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-sm font-semibold transition {{ request()->routeIs('renters.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                            <span>Data Penyewa</span>
                        </a>
                        <a href="{{ route('rentals.index') }}" class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-sm font-semibold transition {{ request()->routeIs('rentals.*') ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:bg-zinc-100' }}">
                            <span>Transaksi Sewa</span>
                        </a>
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-zinc-200/70 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-zinc-500">Laravel 13 • 2026</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-white/85 backdrop-blur-xl border-b border-zinc-200/70 px-4 sm:px-8 h-16 sm:h-20 flex items-center justify-between">
                <div>
                    <h1 class="text-base sm:text-xl font-extrabold tracking-tight">@yield('page_title', 'Dashboard Ringkasan')</h1>
                    <p class="text-xs text-zinc-500 hidden sm:block">@yield('page_subtitle', 'Pantau ketersediaan unit iPhone, jadwal kembali, dan performa sewa hari ini.')</p>
                </div>
                <a href="{{ route('rentals.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white shadow-sm">
                    + Sewa Baru
                </a>
            </header>

            <main class="flex-1 px-4 sm:px-8 py-6 sm:py-8 max-w-7xl w-full mx-auto space-y-6">
                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Nav -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-xl border-t border-zinc-200/80 px-2 py-2">
        <div class="grid grid-cols-5 gap-1 text-[11px] font-semibold">
            <a href="{{ route('dashboard') }}" class="text-center py-2 rounded-2xl {{ request()->routeIs('dashboard') ? 'bg-zinc-900 text-white' : 'text-zinc-500' }}">Home</a>
            <a href="{{ route('iphone-models.index') }}" class="text-center py-2 rounded-2xl {{ request()->routeIs('iphone-models.*') ? 'bg-zinc-900 text-white' : 'text-zinc-500' }}">Model</a>
            <a href="{{ route('iphone-units.index') }}" class="text-center py-2 rounded-2xl {{ request()->routeIs('iphone-units.*') ? 'bg-zinc-900 text-white' : 'text-zinc-500' }}">Unit</a>
            <a href="{{ route('renters.index') }}" class="text-center py-2 rounded-2xl {{ request()->routeIs('renters.*') ? 'bg-zinc-900 text-white' : 'text-zinc-500' }}">Penyewa</a>
            <a href="{{ route('rentals.index') }}" class="text-center py-2 rounded-2xl {{ request()->routeIs('rentals.*') ? 'bg-zinc-900 text-white' : 'text-zinc-500' }}">Sewa</a>
        </div>
    </nav>

    <script>
        function openConfirmModal(actionUrl, label) {
            document.getElementById('confirm-delete-form').action = actionUrl;
            document.getElementById('confirm-message').textContent = `Anda yakin ingin menghapus "${label}"? Data yang dihapus tidak dapat dikembalikan.`;
            const modal = document.getElementById('confirm-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeConfirmModal() {
            const modal = document.getElementById('confirm-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function openReturnModal(actionUrl, code, renter, unit, totalCost, lateFee) {
            document.getElementById('return-form').action = actionUrl;
            document.getElementById('return-modal-title').textContent = `Selesaikan ${code}`;
            document.getElementById('return-late-fee').value = lateFee || 0;
            document.getElementById('return-info').innerHTML = `
                <p>Penyewa: <strong>${renter}</strong></p>
                <p>Unit: <strong>${unit}</strong></p>
                <p>Biaya Sewa Awal: <strong>Rp ${Number(totalCost).toLocaleString('id-ID')}</strong></p>
            `;
            const modal = document.getElementById('return-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeReturnModal() {
            const modal = document.getElementById('return-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>