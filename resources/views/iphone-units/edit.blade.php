@extends('layouts.app')
@section('page_title', 'Edit Unit Fisik iPhone')
@section('page_subtitle', 'Perbarui data unit, IMEI, battery health, atau status unit.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('iphone-units.update', $iphoneUnit) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kode Unit</label>
                <input type="text" name="unit_code" value="{{ old('unit_code', $iphoneUnit->unit_code) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm font-mono bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Pilih Model</label>
                <select name="iphone_model_id" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                    @foreach ($models as $m)
                        <option value="{{ $m->id }}" {{ (string) old('iphone_model_id', $iphoneUnit->iphone_model_id) === (string) $m->id ? 'selected' : '' }}>
                            {{ $m->name }} ({{ $m->storage }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Warna Unit</label>
                <input type="text" name="color" value="{{ old('color', $iphoneUnit->color) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Battery Health (%)</label>
                <input type="number" name="battery_health" value="{{ old('battery_health', $iphoneUnit->battery_health) }}" min="50" max="100" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Nomor IMEI (15 Digit)</label>
            <input type="text" name="imei" value="{{ old('imei', $iphoneUnit->imei) }}" required
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm font-mono bg-zinc-50 border border-zinc-200">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Status Ketersediaan</label>
            <select name="status" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach (['tersedia', 'disewa', 'perawatan'] as $st)
                    <option value="{{ $st }}" {{ old('status', $iphoneUnit->status) === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('iphone-units.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection