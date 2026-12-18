@extends('layouts.app')
@section('page_title', 'Registrasi Penyewa Baru')
@section('page_subtitle', 'Catat data diri penyewa, nomor WhatsApp, dan dokumen jaminan.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('renters.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama sesuai KTP/SIM"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Nomor WhatsApp Aktif</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812-xxxx-xxxx"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jaminan</label>
                <select name="identity_type" class="w-full px-3 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                    @foreach (['KTP', 'SIM A', 'SIM C', 'KTM'] as $t)
                        <option value="{{ $t }}" {{ old('identity_type') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2">
                <label class="block text-xs font-semibold mb-1.5">Nomor Identitas</label>
                <input type="text" name="identity_number" value="{{ old('identity_number') }}" required placeholder="NIK / Nomor Kartu"
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm font-mono bg-zinc-50 border border-zinc-200">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5">Alamat Domisili</label>
            <input type="text" name="address" value="{{ old('address') }}" required placeholder="Alamat lengkap saat ini"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>
        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('renters.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Data</button>
        </div>
    </form>
</div>
@endsection