@extends('layouts.app')
@section('page_title', 'CRUD 2 — Unit Fisik iPhone')
@section('page_subtitle', 'Kelola kode unit, nomor IMEI, kondisi Battery Health, dan status ketersediaan.')

@section('content')
<div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-zinc-100">
        <form method="GET" action="{{ route('iphone-units.index') }}" class="flex flex-col sm:flex-row gap-2 flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode unit, IMEI, warna, atau model..."
                   class="w-full max-w-md px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <select name="status" class="px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="tersedia" {{ $status === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="disewa" {{ $status === 'disewa' ? 'selected' : '' }}>Sedang Disewa</option>
                <option value="perawatan" {{ $status === 'perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
            <button type="submit" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Filter</button>
        </form>
        <a href="{{ route('iphone-units.create') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-sky-600 hover:bg-sky-700 text-white text-center">+ Tambah Unit Fisik</a>
    </div>

    <div class="overflow-x-auto mt-4">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-zinc-200/70 text-[11px] font-bold uppercase text-zinc-400">
                    <th class="py-3.5 px-4">Kode Unit</th>
                    <th class="py-3.5 px-4">Model & Warna</th>
                    <th class="py-3.5 px-4">IMEI / Serial</th>
                    <th class="py-3.5 px-4">Battery Health</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($units as $u)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-indigo-600">{{ $u->unit_code }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-bold">{{ $u->model->name }}</p>
                            <p class="text-xs text-zinc-500">{{ $u->color }} • {{ $u->model->storage }}</p>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-xs">{{ $u->imei }}</td>
                        <td class="py-3.5 px-4 font-bold text-xs">{{ $u->battery_health }}%</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold capitalize {{ $u->status === 'tersedia' ? 'bg-emerald-100 text-emerald-700' : ($u->status === 'disewa' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('iphone-units.edit', $u) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-zinc-100 hover:bg-zinc-200">Edit</a>
                            <button type="button" onclick="openConfirmModal('{{ route('iphone-units.destroy', $u) }}', '{{ $u->unit_code }}')" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-zinc-400">Unit iPhone tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection