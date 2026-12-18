@extends('layouts.app')
@section('page_title', 'Buat Transaksi Sewa Baru')
@section('page_subtitle', 'Pilih penyewa, unit iPhone tersedia, dan periode sewa dengan kalkulasi otomatis.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('rentals.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1.5">Pilih Penyewa</label>
            <select name="renter_id" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach ($renters as $renter)
                    <option value="{{ $renter->id }}" {{ (string) old('renter_id') === (string) $renter->id ? 'selected' : '' }}>
                        {{ $renter->name }} ({{ $renter->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Pilih Unit iPhone Tersedia</label>
            <select name="iphone_unit_id" id="unit-select" onchange="calcTotal()" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach ($units as $u)
                    <option value="{{ $u->id }}" data-rate="{{ $u->model->daily_price }}" {{ (string) old('iphone_unit_id', $preselectUnitId) === (string) $u->id ? 'selected' : '' }}>
                        {{ $u->unit_code }} — {{ $u->model->name }} (Rp {{ number_format($u->model->daily_price, 0, ',', '.') }}/hari)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start-date" onchange="calcTotal()" value="{{ old('start_date', now()->toDateString()) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Rencana Kembali</label>
                <input type="date" name="due_date" id="due-date" onchange="calcTotal()" value="{{ old('due_date', now()->addDays(2)->toDateString()) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-indigo-50/80 border border-indigo-200/70 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase text-indigo-600">Estimasi Total Sewa</p>
                <p id="calc-detail" class="text-xs text-zinc-500 mt-0.5">-</p>
            </div>
            <p id="calc-total" class="text-lg font-extrabold text-indigo-700">Rp 0</p>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Catatan Kondisi / Keperluan</label>
            <input type="text" name="notes" value="{{ old('notes', 'Unit dicek mulus sebelum serah terima') }}"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('rentals.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Transaksi</button>
        </div>
    </form>
</div>

<script>
    function calcTotal() {
        const sel = document.getElementById('unit-select');
        const rate = Number(sel.options[sel.selectedIndex]?.dataset?.rate || 0);
        const start = new Date(document.getElementById('start-date').value);
        const end = new Date(document.getElementById('due-date').value);
        const days = Math.max(1, Math.round((end - start) / (1000 * 60 * 60 * 24)));
        document.getElementById('calc-detail').textContent = `${days} hari × Rp ${rate.toLocaleString('id-ID')}/hari`;
        document.getElementById('calc-total').textContent = `Rp ${(days * rate).toLocaleString('id-ID')}`;
    }
    window.addEventListener('DOMContentLoaded', calcTotal);
</script>
@endsection