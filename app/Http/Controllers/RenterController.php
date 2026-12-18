<?php

namespace App\Http\Controllers;

use App\Models\Renter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RenterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $renters = Renter::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('identity_number', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('renters.index', compact('renters', 'search'));
    }

    public function create()
    {
        return view('renters.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'identity_type' => ['required', Rule::in(['KTP', 'SIM A', 'SIM C', 'KTM'])],
            'identity_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        Renter::create($validated);

        return redirect()->route('renters.index')
            ->with('success', 'Penyewa baru berhasil ditambahkan.');
    }

    public function edit(Renter $renter)
    {
        return view('renters.edit', compact('renter'));
    }

    public function update(Request $request, Renter $renter)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'identity_type' => ['required', Rule::in(['KTP', 'SIM A', 'SIM C', 'KTM'])],
            'identity_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $renter->update($validated);

        return redirect()->route('renters.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    public function destroy(Renter $renter)
    {
        if ($renter->rentals()->exists()) {
            return back()->with('error', 'Penyewa tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $renter->delete();

        return redirect()->route('renters.index')
            ->with('success', 'Data penyewa berhasil dihapus.');
    }
}