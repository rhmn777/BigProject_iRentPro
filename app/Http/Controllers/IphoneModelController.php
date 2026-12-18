<?php

namespace App\Http\Controllers;

use App\Models\IphoneModel;
use Illuminate\Http\Request;

class IphoneModelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $models = IphoneModel::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('storage', 'like', "%{$search}%")
                      ->orWhere('daily_price', 'like', "%{$search}%")
                      ->orWhere('accessories', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('iphone-models.index', compact('models', 'search'));
    }

    public function create()
    {
        return view('iphone-models.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'storage' => ['required', 'string', 'max:30'],
            'daily_price' => ['required', 'integer', 'min:10000'],
            'deposit' => ['required', 'integer', 'min:0'],
            'accessories' => ['required', 'string', 'max:255'],
        ]);

        IphoneModel::create($validated);

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone baru berhasil ditambahkan.');
    }

    public function edit(IphoneModel $iphoneModel)
    {
        return view('iphone-models.edit', compact('iphoneModel'));
    }

    public function update(Request $request, IphoneModel $iphoneModel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'storage' => ['required', 'string', 'max:30'],
            'daily_price' => ['required', 'integer', 'min:10000'],
            'deposit' => ['required', 'integer', 'min:0'],
            'accessories' => ['required', 'string', 'max:255'],
        ]);

        $iphoneModel->update($validated);

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone berhasil diperbarui.');
    }

    public function destroy(IphoneModel $iphoneModel)
    {
        if ($iphoneModel->units()->exists()) {
            return back()->with('error', 'Model tidak dapat dihapus karena masih digunakan oleh unit fisik.');
        }

        $iphoneModel->delete();

        return redirect()->route('iphone-models.index')
            ->with('success', 'Model iPhone berhasil dihapus.');
    }
}