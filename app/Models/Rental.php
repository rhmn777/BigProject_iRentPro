<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    protected $fillable = [
        'rental_code',
        'renter_id',
        'iphone_unit_id',
        'start_date',
        'due_date',
        'rental_days',
        'daily_rate_snapshot',
        'total_amount',
        'late_fee',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
    ];

    public function renter(): BelongsTo
    {
        return $this->belongsTo(Renter::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(IphoneUnit::class, 'iphone_unit_id');
    }

    /**
     * Hitung jumlah hari keterlambatan dari due_date sampai hari ini.
     */
    public function getLateDaysAttribute(): int
    {
        if ($this->status === 'selesai') {
            return 0;
        }

        $today = Carbon::today();
        $due = Carbon::parse($this->due_date)->startOfDay();

        return $today->greaterThan($due) ? (int) $due->diffInDays($today) : 0;
    }

    /**
     * Sinkronisasi otomatis status & denda untuk semua transaksi yang belum selesai.
     */
    public static function syncOverdueStatuses(): void
    {
        $today = Carbon::today();

        $activeRentals = self::where('status', '!=', 'selesai')->get();

        foreach ($activeRentals as $rental) {
            $due = Carbon::parse($rental->due_date)->startOfDay();

            if ($today->greaterThan($due)) {
                $lateDays = (int) $due->diffInDays($today);
                $calculatedFee = $lateDays * $rental->daily_rate_snapshot;

                if ($rental->status !== 'terlambat' || (int) $rental->late_fee !== (int) $calculatedFee) {
                    $rental->update([
                        'status' => 'terlambat',
                        'late_fee' => $calculatedFee,
                    ]);
                }
            } elseif ($rental->status === 'terlambat') {
                // Jika due_date diperpanjang ke hari ini / masa depan
                $rental->update([
                    'status' => 'sedang_disewa',
                    'late_fee' => 0,
                ]);
            }
        }
    }
}