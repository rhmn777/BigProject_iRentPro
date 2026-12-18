@extends('layouts.app')
@section('page_title', 'Dashboard Ringkasan')
@section('page_subtitle', 'Pantau ketersediaan unit iPhone, jadwal kembali, dan performa sewa hari ini.')

@section('content')
<!-- Hero Banner -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-zinc-900 via-zinc-900 to-indigo-950 text-white p-6 sm:p-8 border border-zinc-800 shadow-lg">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="space-y-2 max-w-xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-medium text-indigo-200">
                Sistem Informasi Penyewaan iPhone • Laravel 13
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Kelola Sewa iPhone Lebih Cepat, Rapi & Real-Time.
            </h2>
            <p class="text-sm text-zinc-300">
                Cek status IMEI, Battery Health, data jaminan penyewa, hingga kalkulasi tarif harian dan denda pengembalian dalam satu tempat.
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('iphone-units.index') }}" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold bg-white text-zinc-900 hover:bg-zinc-100 transition">
                Cek Stok Unit
            </a>
            <a href="{{ route('rentals.index') }}" class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold bg-white/10 text-white border border-white/15 hover:bg-white/15 transition">
                Lihat Transaksi
            </a>
        </div>
    </div>
</div>

<!-- 4 Metric Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-zinc-500">Total Unit iPhone</span>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-600">
                {{ $availableUnits->count() }} Tersedia
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3">{{ $totalUnits }} <span class="text-sm font-medium text-zinc-400">Unit</span></p>
        <p class="text-xs text-zinc-500 mt-1">{{ $rentedUnitsCount }} unit sedang disewa pelanggan</p>
    </div>

    <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-zinc-500">Sewa Aktif</span>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-600">
                Berjalan
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3">{{ $activeRentals->count() }} <span class="text-sm font-medium text-zinc-400">Transaksi</span></p>
        <p class="text-xs text-zinc-500 mt-1">Dari total {{ $totalRenters }} penyewa terdaftar</p>
    </div>

    <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-zinc-500">Jatuh Tempo / Telat</span>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600">
                Perlu Follow-up
            </span>
        </div>
        <p class="text-3xl font-extrabold mt-3 text-rose-600">{{ $overdueCount }} <span class="text-sm font-medium text-zinc-400">Unit</span></p>
        <p class="text-xs text-zinc-500 mt-1">Segera konfirmasi pengembalian</p>
    </div>

    <div class="bg-white rounded-3xl border border-zinc-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-zinc-500">Pendapatan Sewa</span>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-600">
                Akumulasi
            </span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold mt-3">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="text-xs text-zinc-500 mt-1">Termasuk biaya sewa & denda</p>
    </div>
</div>

<!-- Active Rentals & 4 CRUD Quick Links -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base sm:text-lg font-bold">Sewa Aktif & Jadwal Pengembalian</h3>
                <p class="text-xs text-zinc-500">Unit yang sedang dibawa penyewa beserta batas waktu kembali</p>
            </div>
            <a href="{{ route('rentals.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                Semua Transaksi →
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($activeRentals as $r)
                <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded-lg bg-zinc-200/80">{{ $r->rental_code }}</span>
                            <span class="text-sm font-bold">{{ $r->renter->name }}</span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $r->status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $r->status === 'terlambat' ? 'Terlambat Kembali' : 'Sedang Disewa' }}
                            </span>
                        </div>
                        <p class="text-xs text-zinc-500 mt-1">
                            {{ $r->unit->model->name }} ({{ $r->unit->unit_code }}) • Kembali: <strong>{{ $r->due_date->format('Y-m-d') }}</strong>
                        </p>
                    </div>
                    <button type="button"
                            onclick="openReturnModal('{{ route('rentals.return', $r) }}', '{{ $r->rental_code }}', '{{ addslashes($r->renter->name) }}', '{{ $r->unit->unit_code }}', {{ $r->total_amount }}, {{ $r->late_fee }})"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white whitespace-nowrap">
                        Proses Kembali
                    </button>
                </div>
            @empty
                <div class="p-6 text-center rounded-2xl bg-zinc-50 text-sm text-zinc-500">
                    Semua unit sudah dikembalikan. Belum ada sewa aktif.
                </div>
            @endforelse
        </div>
    </div>

</div>

<!-- Available Units Catalog -->
<div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
    <div class="mb-4">
        <h3 class="text-base sm:text-lg font-bold">Katalog Unit Siap Sewa</h3>
        <p class="text-xs text-zinc-500">Unit berstatus tersedia yang siap langsung ditransaksikan</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($availableUnits as $u)
            <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200/70 flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-[11px] font-bold text-indigo-600">{{ $u->unit_code }}</span>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">BH {{ $u->battery_health }}%</span>
                    </div>
                    <h4 class="font-bold text-sm mt-1.5">{{ $u->model->name }} <span class="text-zinc-400 font-normal">({{ $u->model->storage }})</span></h4>
                    <p class="text-xs text-zinc-500 mt-0.5">Warna: {{ $u->color }}</p>
                </div>
                <div class="pt-2.5 border-t border-zinc-200/60 flex items-center justify-between">
                    <span class="text-xs font-extrabold">Rp {{ number_format($u->model->daily_price, 0, ',', '.') }}<span class="font-normal text-zinc-400">/hari</span></span>
                    <a href="{{ route('rentals.create', ['unit_id' => $u->id]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">Sewakan →</a>
                </div>
            </div>
        @empty
            <p class="text-sm text-zinc-500">Tidak ada unit tersedia saat ini.</p>
        @endforelse
    </div>
</div>
@endsection