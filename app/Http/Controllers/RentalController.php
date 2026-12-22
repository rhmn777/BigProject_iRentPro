<?php

namespace App\Http\Controllers;

use App\Models\IphoneUnit;
use App\Models\Rental;
use App\Models\Renter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        Rental::syncOverdueStatuses();

        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $rentals = Rental::with(['renter', 'unit.model'])
            ->when($search, function ($query, $search) {
                $query->where('rental_code', 'like', "%{$search}%")
                      ->orWhereHas('renter', fn ($r) => $r->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('unit', fn ($u) => $u->where('unit_code', 'like', "%{$search}%"));
            })
            ->when($status && $status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('rentals.index', compact('rentals', 'search', 'status'));
    }

    public function create(Request $request)
    {
        $renters = Renter::orderBy('name')->get();
        $units = IphoneUnit::with('model')->where('status', 'tersedia')->orderBy('unit_code')->get();
        $preselectUnitId = $request->query('unit_id');

        return view('rentals.create', compact('renters', 'units', 'preselectUnitId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'renter_id' => ['required', 'exists:renters,id'],
            'iphone_unit_id' => ['required', 'exists:iphone_units,id'],
            'start_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $rentalCode = '';

        DB::transaction(function () use ($validated, &$rentalCode) {
            $unit = IphoneUnit::with('model')->lockForUpdate()->findOrFail($validated['iphone_unit_id']);
            $start = Carbon::parse($validated['start_date']);
            $due = Carbon::parse($validated['due_date']);
            $days = max(1, $start->diffInDays($due));
            $rate = $unit->model->daily_price;
            $nextNumber = (Rental::max('id') ?? 0) + 1;
            $rentalCode = 'RNT-' . now()->format('Ym') . str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);

            Rental::create([
                'rental_code' => $rentalCode,
                'renter_id' => $validated['renter_id'],
                'iphone_unit_id' => $unit->id,
                'start_date' => $start->toDateString(),
                'due_date' => $due->toDateString(),
                'rental_days' => $days,
                'daily_rate_snapshot' => $rate,
                'total_amount' => $days * $rate,
                'late_fee' => 0,
                'status' => 'sedang_disewa',
                'notes' => $validated['notes'] ?? null,
            ]);

            $unit->update(['status' => 'disewa']);
        });

        return redirect()->route('rentals.index')
            ->with('success', "Transaksi {$rentalCode} berhasil dibuat!");
    }

    public function edit(Rental $rental)
    {
        Rental::syncOverdueStatuses();
        $rental->refresh();

        $renters = Renter::orderBy('name')->get();
        $units = IphoneUnit::with('model')
            ->where('status', 'tersedia')
            ->orWhere('id', $rental->iphone_unit_id)
            ->orderBy('unit_code')
            ->get();

        return view('rentals.edit', compact('rental', 'renters', 'units'));
    }

public function update(Request $request, Rental $rental)
{
    $validated = $request->validate([
        'renter_id' => ['required', 'exists:renters,id'],
        'iphone_unit_id' => ['required', 'exists:iphone_units,id'],
        'start_date' => ['required', 'date'],
        'due_date' => ['required', 'date', 'after_or_equal:start_date'],
        'late_fee' => ['nullable', 'integer', 'min:0'],
        'status' => ['required', Rule::in(['sedang_disewa', 'terlambat', 'selesai'])],
        'notes' => ['nullable', 'string', 'max:255'],
    ]);

    DB::transaction(function () use ($validated, $rental) {
        if ($rental->iphone_unit_id != $validated['iphone_unit_id']) {
            if ($rental->status !== 'selesai') {
                $rental->unit()->update(['status' => 'tersedia']);
            }
            if ($validated['status'] !== 'selesai') {
                IphoneUnit::where('id', $validated['iphone_unit_id'])->update(['status' => 'disewa']);
            }
        } elseif ($validated['status'] === 'selesai') {
            $rental->unit()->update(['status' => 'tersedia']);
        } else {
            $rental->unit()->update(['status' => 'disewa']);
        }

        $unit = IphoneUnit::with('model')->findOrFail($validated['iphone_unit_id']);
        $start = Carbon::parse($validated['start_date'])->startOfDay();
        $due = Carbon::parse($validated['due_date'])->startOfDay();
        $today = Carbon::today();
        $days = max(1, (int) $start->diffInDays($due));
        $rate = $unit->model->daily_price;

        $status = $validated['status'];
        $lateFee = (int) ($validated['late_fee'] ?? 0);

        // Jika belum selesai, deteksi otomatis jatuh tempo & denda = hari terlambat × tarif sewa
        if ($status !== 'selesai') {
            if ($today->greaterThan($due)) {
                $lateDays = (int) $due->diffInDays($today);
                $status = 'terlambat';
                $lateFee = $lateDays * $rate;
            } else {
                $status = 'sedang_disewa';
                $lateFee = 0;
            }
        }

        $rental->update([
            'renter_id' => $validated['renter_id'],
            'iphone_unit_id' => $unit->id,
            'start_date' => $start->toDateString(),
            'due_date' => $due->toDateString(),
            'rental_days' => $days,
            'daily_rate_snapshot' => $rate,
            'total_amount' => $days * $rate,
            'late_fee' => $lateFee,
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);
    });

    return redirect()->route('rentals.index')
        ->with('success', 'Transaksi sewa berhasil diperbarui.');
}

    public function returnUnit(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'late_fee' => ['required', 'integer', 'min:0'],
            'return_condition' => ['required', Rule::in(['tersedia', 'perawatan'])],
        ]);

        DB::transaction(function () use ($validated, $rental) {
            $rental->update([
                'late_fee' => $validated['late_fee'],
                'status' => 'selesai',
            ]);

            $rental->unit()->update([
                'status' => $validated['return_condition'],
            ]);
        });

        return back()->with('success', "Pengembalian {$rental->rental_code} selesai dicatat.");
    }

    public function destroy(Rental $rental)
    {
        DB::transaction(function () use ($rental) {
            if ($rental->status !== 'selesai') {
                $rental->unit()->update(['status' => 'tersedia']);
            }
            $rental->delete();
        });

        return redirect()->route('rentals.index')
            ->with('success', 'Transaksi sewa berhasil dihapus.');
    }
}