@extends('layouts.app')
@section('page_title', 'CRUD 1 — Model & Tarif Sewa')
@section('page_subtitle', 'Kelola daftar seri iPhone, kapasitas penyimpanan, tarif harian, dan uang jaminan.')

@section('content')
<div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-zinc-100">
        <form method="GET" action="{{ route('iphone-models.index') }}" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari model iPhone, kapasitas, atau tarif..."
                   class="w-full px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Cari</button>
        </form>
        <a href="{{ route('iphone-models.create') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-violet-600 hover:bg-violet-700 text-white text-center">+ Tambah Model iPhone</a>
    </div>

    <div class="overflow-x-auto mt-4">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-zinc-200/70 text-[11px] font-bold uppercase text-zinc-400">
                    <th class="py-3.5 px-4">Model iPhone</th>
                    <th class="py-3.5 px-4">Kapasitas</th>
                    <th class="py-3.5 px-4">Tarif / Hari</th>
                    <th class="py-3.5 px-4">Deposit Jaminan</th>
                    <th class="py-3.5 px-4">Kelengkapan</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($models as $m)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="py-3.5 px-4 font-bold">{{ $m->name }}</td>
                        <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-xl text-xs font-semibold bg-zinc-100">{{ $m->storage }}</span></td>
                        <td class="py-3.5 px-4 font-bold text-indigo-600">Rp {{ number_format($m->daily_price, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4">Rp {{ number_format($m->deposit, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-xs text-zinc-500 max-w-xs truncate">{{ $m->accessories }}</td>
                        <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('iphone-models.edit', $m) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-zinc-100 hover:bg-zinc-200">Edit</a>
                            <button type="button" onclick="openConfirmModal('{{ route('iphone-models.destroy', $m) }}', '{{ addslashes($m->name) }}')" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-8 text-center text-zinc-400">Data model iPhone tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection