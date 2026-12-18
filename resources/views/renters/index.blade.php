@extends('layouts.app')
@section('page_title', 'CRUD 3 — Data Penyewa')
@section('page_subtitle', 'Kelola identitas penyewa, kontak WhatsApp, dan dokumen jaminan.')

@section('content')
<div class="bg-white rounded-3xl border border-zinc-200/80 p-5 sm:p-6 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-zinc-100">
        <form method="GET" action="{{ route('renters.index') }}" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama penyewa, no. WA, atau no. KTP/SIM..."
                   class="w-full px-4 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Cari</button>
        </form>
        <a href="{{ route('renters.create') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-amber-600 hover:bg-amber-700 text-white text-center">+ Tambah Penyewa</a>
    </div>

    <div class="overflow-x-auto mt-4">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-zinc-200/70 text-[11px] font-bold uppercase text-zinc-400">
                    <th class="py-3.5 px-4">Nama Lengkap</th>
                    <th class="py-3.5 px-4">No. WhatsApp</th>
                    <th class="py-3.5 px-4">Identitas Jaminan</th>
                    <th class="py-3.5 px-4">Domisili</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($renters as $r)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="py-3.5 px-4 font-bold">{{ $r->name }}</td>
                        <td class="py-3.5 px-4 font-mono text-xs">{{ $r->phone }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded-lg text-[11px] font-bold bg-amber-100 text-amber-800 mr-1.5">{{ $r->identity_type }}</span>
                            <span class="font-mono text-xs">{{ $r->identity_number }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-zinc-500">{{ $r->address }}</td>
                        <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                            <a href="{{ route('renters.edit', $r) }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-zinc-100 hover:bg-zinc-200">Edit</a>
                            <button type="button" onclick="openConfirmModal('{{ route('renters.destroy', $r) }}', '{{ addslashes($r->name) }}')" class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-600">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-zinc-400">Data penyewa tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection