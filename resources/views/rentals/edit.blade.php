@extends('layouts.app')
@section('page_title', 'Edit Transaksi Sewa')
@section('page_subtitle', 'Perbarui penyewa, unit, periode sewa, denda otomatis, atau status transaksi.')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-3xl border border-zinc-200/80 p-6 shadow-sm">
    <form action="{{ route('rentals.update', $rental) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold mb-1.5">Pilih Penyewa</label>
            <select name="renter_id" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach ($renters as $renter)
                    <option value="{{ $renter->id }}" {{ (string) old('renter_id', $rental->renter_id) === (string) $renter->id ? 'selected' : '' }}>
                        {{ $renter->name }} ({{ $renter->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Pilih Unit iPhone</label>
            <select name="iphone_unit_id" id="unit-select" onchange="calcEditTotal()" required class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                @foreach ($units as $u)
                    <option value="{{ $u->id }}" data-rate="{{ $u->model->daily_price }}" {{ (string) old('iphone_unit_id', $rental->iphone_unit_id) === (string) $u->id ? 'selected' : '' }}>
                        {{ $u->unit_code }} — {{ $u->model->name }} (Rp {{ number_format($u->model->daily_price, 0, ',', '.') }}/hari)
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start-date" onchange="calcEditTotal()" value="{{ old('start_date', $rental->start_date->format('Y-m-d')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Rencana Kembali</label>
                <input type="date" name="due_date" id="due-date" onchange="calcEditTotal()" value="{{ old('due_date', $rental->due_date->format('Y-m-d')) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Denda Otomatis (Rp)</label>
                <input type="number" name="late_fee" id="late-fee" value="{{ old('late_fee', $rental->late_fee) }}" min="0"
                       oninput="updateGrandTotal()"
                       class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                <p id="late-info" class="text-[11px] text-rose-600 font-medium mt-1"></p>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Status Sewa</label>
                <select name="status" id="status-select" onchange="calcEditTotal()" class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
                    @foreach (['sedang_disewa', 'terlambat', 'selesai'] as $st)
                        <option value="{{ $st }}" {{ old('status', $rental->status) === $st ? 'selected' : '' }}>
                            {{ str_replace('_', ' ', strtoupper($st)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-indigo-50/80 border border-indigo-200/70 space-y-1.5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase text-indigo-600">Estimasi Biaya Sewa</p>
                    <p id="calc-detail" class="text-xs text-zinc-500 mt-0.5">-</p>
                </div>
                <p id="calc-total" class="text-lg font-extrabold text-indigo-700">Rp 0</p>
            </div>
            <div class="pt-2 border-t border-indigo-200/60 flex items-center justify-between text-xs">
                <span class="font-semibold text-zinc-600">Total Tagihan (Sewa + Denda)</span>
                <span id="grand-total" class="font-extrabold text-zinc-900">Rp 0</span>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Catatan Kondisi / Keperluan</label>
            <input type="text" name="notes" value="{{ old('notes', $rental->notes) }}"
                   class="w-full px-3.5 py-2.5 rounded-2xl text-sm bg-zinc-50 border border-zinc-200">
        </div>

        <div class="flex justify-end gap-2 pt-3 border-t border-zinc-100">
            <a href="{{ route('rentals.index') }}" class="px-4 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-100 hover:bg-zinc-200">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-2xl text-sm font-semibold bg-zinc-900 hover:bg-zinc-800 text-white">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
    let baseRentalTotal = 0;

    function calcEditTotal() {
        const sel = document.getElementById('unit-select');
        const rate = Number(sel.options[sel.selectedIndex]?.dataset?.rate || 0);
        const startVal = document.getElementById('start-date').value;
        const dueVal = document.getElementById('due-date').value;
        const statusSel = document.getElementById('status-select');
        const lateFeeInput = document.getElementById('late-fee');
        const lateInfo = document.getElementById('late-info');

        if (!startVal || !dueVal) return;

        const start = new Date(startVal + 'T00:00:00');
        const due = new Date(dueVal + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const days = Math.max(1, Math.round((due - start) / (1000 * 60 * 60 * 24)));
        baseRentalTotal = days * rate;

        document.getElementById('calc-detail').textContent = `${days} hari × Rp ${rate.toLocaleString('id-ID')}/hari`;
        document.getElementById('calc-total').textContent = `Rp ${baseRentalTotal.toLocaleString('id-ID')}`;

        // Jika status belum selesai, deteksi otomatis keterlambatan & denda
        if (statusSel.value !== 'selesai') {
            const diffDays = Math.round((today - due) / (1000 * 60 * 60 * 24));
            if (diffDays > 0) {
                statusSel.value = 'terlambat';
                const autoFee = diffDays * rate;
                lateFeeInput.value = autoFee;
                lateInfo.textContent = `Terlambat ${diffDays} hari × Rp ${rate.toLocaleString('id-ID')}/hari`;
            } else {
                statusSel.value = 'sedang_disewa';
                lateFeeInput.value = 0;
                lateInfo.textContent = 'Belum jatuh tempo';
            }
        } else {
            lateInfo.textContent = 'Transaksi selesai (denda terkunci)';
        }

        updateGrandTotal();
    }

    function updateGrandTotal() {
        const fee = Number(document.getElementById('late-fee').value || 0);
        document.getElementById('grand-total').textContent = `Rp ${(baseRentalTotal + fee).toLocaleString('id-ID')}`;
    }

    window.addEventListener('DOMContentLoaded', calcEditTotal);
</script>
@endsection