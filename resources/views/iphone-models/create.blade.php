@extends('layouts.app')
@section('page_title', 'Tambah Model iPhone Baru')
@section('page_subtitle', 'Isi detail model, kapasitas penyimpanan, tarif harian, dan uang jaminan.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('iphone-models.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1.5">Nama Model iPhone</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: iPhone 15 Pro Max"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kapasitas</label>
                <select name="storage" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                    @foreach (['128 GB', '256 GB', '512 GB', '1 TB'] as $s)
                        <option value="{{ $s }}" {{ old('storage') === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tarif Sewa / Hari (Rp)</label>
                <input type="number" name="daily_price" value="{{ old('daily_price', 200000) }}" min="10000" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Uang Jaminan / Deposit (Rp)</label>
            <input type="number" name="deposit" value="{{ old('deposit', 350000) }}" min="0" required
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Kelengkapan Paket</label>
            <input type="text" name="accessories" value="{{ old('accessories', 'Kabel USB-C, Case Pelindung') }}" required
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('iphone-models.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Data</button>
        </div>
    </form>
</div>
@endsection