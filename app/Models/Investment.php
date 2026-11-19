<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_name',
        'amount',
        'roi',
        'expected_return',
        'duration',
        'duration_days',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'amount' => 'decimal:2',
        'expected_return' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Complete active investments whose duration has elapsed and credit their
     * expected return to the investor's balance.
     */
    public static function completeDue(?int $userId = null): int
    {
        $query = static::where('status', 'active')
            ->where('end_date', '<=', now());

        if ($userId !== null) {
            $query->where('user_id', $userId);
        }

        $completed = 0;

        foreach ($query->pluck('id') as $investmentId) {
            $wasCompleted = DB::transaction(function () use ($investmentId) {
                $investment = static::whereKey($investmentId)
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->first();

                if (! $investment) {
                    return false;
                }

                $investment->update(['status' => 'completed']);

                $user = $investment->user;
                $oldBalance = $user->balance;
                $user->increment('balance', $investment->expected_return);
                $newBalance = $user->fresh()->balance;

                Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'profit',
                    'amount' => $investment->expected_return,
                    'balance_before' => $oldBalance,
                    'balance_after' => $newBalance,
                    'status' => 'completed',
                    'reference' => 'INV-RET-'.strtoupper(uniqid()),
                    'description' => 'Return from '.$investment->plan_name,
                ]);

                return true;
            });

            if ($wasCompleted) {
                $completed++;
            }
        }

        return $completed;
    }
}
