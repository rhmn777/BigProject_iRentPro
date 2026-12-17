<?php

namespace App\Http\Controllers;

use App\Models\IphoneUnit;
use App\Models\Rental;
use App\Models\Renter;

class DashboardController extends Controller
{
    public function index()
    {
        Rental::syncOverdueStatuses();

        $totalUnits = IphoneUnit::count();
        $availableUnits = IphoneUnit::with('model')
            ->where('status', 'tersedia')
            ->orderBy('unit_code')
            ->get();
        $rentedUnitsCount = IphoneUnit::where('status', 'disewa')->count();
        $totalRenters = Renter::count();

        $activeRentals = Rental::with(['renter', 'unit.model'])
            ->whereIn('status', ['sedang_disewa', 'terlambat'])
            ->orderBy('due_date')
            ->get();

        $overdueCount = Rental::where('status', 'terlambat')->count();
        $totalRevenue = Rental::selectRaw('COALESCE(SUM(total_amount + late_fee), 0) as total')
            ->value('total');

        return view('dashboard.index', compact(
            'totalUnits',
            'availableUnits',
            'rentedUnitsCount',
            'totalRenters',
            'activeRentals',
            'overdueCount',
            'totalRevenue'
        ));
    }
}