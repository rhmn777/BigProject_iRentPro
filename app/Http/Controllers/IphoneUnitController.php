<?php

namespace App\Http\Controllers;

use App\Models\IphoneModel;
use App\Models\IphoneUnit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IphoneUnitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $units = IphoneUnit::with('model')
            ->when($search, function ($query, $search) {
                $query->where('unit_code', 'like', "%{$search}%")
                      ->orWhere('imei', 'like', "%{$search}%")
                      ->orWhere('color', 'like', "%{$search}%")
                      ->orWhereHas('model', fn ($m) => $m->where('name', 'like', "%{$search}%"));
            })
            ->when($status && $status !== 'all', fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('iphone-units.index', compact('units', 'search', 'status'));
    }

    public function create()
    {
        $models = IphoneModel::orderBy('name')->get();
        return view('iphone-units.create', compact('models'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iphone_model_id' => ['required', 'exists:iphone_models,id'],
            'unit_code' => ['required', 'string', 'max:30', 'unique:iphone_units,unit_code'],
            'color' => ['required', 'string', 'max:50'],
            'imei' => ['required', 'string', 'max:30', 'unique:iphone_units,imei'],
            'battery_health' => ['required', 'integer', 'min:50', 'max:100'],
            'status' => ['required', Rule::in(['tersedia', 'disewa', 'perawatan'])],
        ]);

        $validated['unit_code'] = strtoupper($validated['unit_code']);
        IphoneUnit::create($validated);

        return redirect()->route('iphone-units.index')
            ->with('success', 'Unit fisik baru berhasil didaftarkan.');
    }

    public function edit(IphoneUnit $iphoneUnit)
    {
        $models = IphoneModel::orderBy('name')->get();
        return view('iphone-units.edit', compact('iphoneUnit', 'models'));
    }

    public function update(Request $request, IphoneUnit $iphoneUnit)
    {
        $validated = $request->validate([
            'iphone_model_id' => ['required', 'exists:iphone_models,id'],
            'unit_code' => ['required', 'string', 'max:30', Rule::unique('iphone_units', 'unit_code')->ignore($iphoneUnit->id)],
            'color' => ['required', 'string', 'max:50'],
            'imei' => ['required', 'string', 'max:30', Rule::unique('iphone_units', 'imei')->ignore($iphoneUnit->id)],
            'battery_health' => ['required', 'integer', 'min:50', 'max:100'],
            'status' => ['required', Rule::in(['tersedia', 'disewa', 'perawatan'])],
        ]);

        $validated['unit_code'] = strtoupper($validated['unit_code']);
        $iphoneUnit->update($validated);

        return redirect()->route('iphone-units.index')
            ->with('success', 'Data unit iPhone diperbarui.');
    }

    public function destroy(IphoneUnit $iphoneUnit)
    {
        if ($iphoneUnit->rentals()->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena memiliki riwayat transaksi sewa.');
        }

        $iphoneUnit->delete();

        return redirect()->route('iphone-units.index')
            ->with('success', 'Unit iPhone berhasil dihapus.');
    }
}