@extends('layouts.app')
@section('page_title', 'Tambah Unit Fisik iPhone')
@section('page_subtitle', 'Daftarkan unit fisik baru beserta kode unit, IMEI, warna, dan battery health.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('iphone-units.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kode Unit</label>
                <input type="text" name="unit_code" value="{{ old('unit_code') }}" required placeholder="IPH-15PM-02"
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm font-mono bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Pilih Model</label>
                <select name="iphone_model_id" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                    @foreach ($models as $m)
                        <option value="{{ $m->id }}" {{ (string) old('iphone_model_id') === (string) $m->id ? 'selected' : '' }}>
                            {{ $m->name }} ({{ $m->storage }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Warna Unit</label>
                <input type="text" name="color" value="{{ old('color', 'Natural Titanium') }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Battery Health (%)</label>
                <input type="number" name="battery_health" value="{{ old('battery_health', 98) }}" min="50" max="100" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Nomor IMEI (15 Digit)</label>
            <input type="text" name="imei" value="{{ old('imei') }}" required placeholder="356982110482910"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm font-mono bg-zinc-50 border border-zinc-200">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Status Ketersediaan</label>
            <select name="status" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach (['tersedia', 'disewa', 'perawatan'] as $st)
                    <option value="{{ $st }}" {{ old('status', 'tersedia') === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('iphone-units.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Data</button>
        </div>
    </form>
</div>
@endsection