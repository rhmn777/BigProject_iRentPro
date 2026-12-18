@extends('layouts.app')
@section('page_title', 'CRUD 4 — Transaksi Sewa & Pengembalian')
@section('page_subtitle', 'Catat penyewaan baru, kalkulasi durasi otomatis, dan proses pengembalian unit.')

@section('content')
<div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-zinc-100">
        <form method="GET" action="{{ route('rentals.index') }}" class="flex flex-col sm:flex-row gap-2 flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode transaksi, penyewa, atau kode unit..."
                   class="w-full max-w-md px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <select name="status" class="px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status Sewa</option>
                <option value="sedang_disewa" {{ $status === 'sedang_disewa' ? 'selected' : '' }}>Sedang Disewa</option>
                <option value="terlambat" {{ $status === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Filter</button>
        </form>
        <a href="{{ route('rentals.create') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white text-center">+ Buat Transaksi Sewa</a>
    </div>

    <div class="overflow-x-auto mt-4">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-zinc-200/70 text-[11px] font-bold uppercase text-zinc-400">
                    <th class="py-3.5 px-4">Kode Sewa</th>
                    <th class="py-3.5 px-4">Penyewa</th>
                    <th class="py-3.5 px-4">Unit iPhone</th>
                    <th class="py-3.5 px-4">Periode Sewa</th>
                    <th class="py-3.5 px-4">Total Biaya</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($rentals as $r)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="py-3.5 px-4 font-mono text-xs font-bold">{{ $r->rental_code }}</td>
                        <td class="py-3.5 px-4 font-semibold">{{ $r->renter->name }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-xs">{{ $r->unit->model->name }}</p>
                            <p class="font-mono text-[11px] text-zinc-500">{{ $r->unit->unit_code }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-xs">
                            {{ $r->start_date->format('Y-m-d') }} → {{ $r->due_date->format('Y-m-d') }}
                            <span class="block text-zinc-400">{{ $r->rental_days }} Hari</span>
                        </td>
                        <td class="py-3.5 px-4 font-bold">
                            Rp {{ number_format($r->total_amount + $r->late_fee, 0, ',', '.') }}
                            @if ($r->late_fee > 0)
                                <span class="block text-[10px] text-rose-500">+Denda Rp {{ number_format($r->late_fee, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold capitalize {{ $r->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($r->status === 'terlambat' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ str_replace('_', ' ', $r->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                            @if ($r->status !== 'selesai')
                                <button type="button" onclick="openReturnModal('{{ route('rentals.return', $r) }}', '{{ $r->rental_code }}', '{{ addslashes($r->renter->name) }}', '{{ $r->unit->unit_code }}', {{ $r->total_amount }}, {{ $r->late_fee }})" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white">Kembali</button>
                            @endif
                            <a href="{{ route('rentals.edit', $r) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-zinc-100 hover:bg-zinc-200">Edit</a>
                            <button type="button" onclick="openConfirmModal('{{ route('rentals.destroy', $r) }}', '{{ $r->rental_code }}')" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-8 text-center text-zinc-400">Transaksi sewa tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection