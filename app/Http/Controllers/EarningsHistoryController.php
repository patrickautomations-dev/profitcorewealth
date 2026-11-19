<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EarningsHistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Profits, losses and loss reversals all make up the user's P&L history
        $earnings = Transaction::where('user_id', $user->id)
            ->whereIn('type', ['profit', 'loss', 'loss_reversal'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $base = Transaction::where('user_id', $user->id);

        // Net earnings = profits - losses + reversals (a reversal refunds a prior loss)
        $net = fn ($query) => round(
            (clone $query)->where('type', 'profit')->sum('amount')
            - (clone $query)->where('type', 'loss')->sum('amount')
            + (clone $query)->where('type', 'loss_reversal')->sum('amount'),
            2
        );

        $totalEarnings = $net($base);

        $averageEarnings = $earnings->total() > 0
            ? round($totalEarnings / $earnings->total(), 2)
            : 0;

        // Calculate monthly earnings (current month)
        $monthlyEarnings = $net((clone $base)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', date('m')));

        // Calculate today's earnings
        $todayEarnings = $net((clone $base)
            ->whereDate('created_at', now()->toDateString()));
        
        return view('dashboard.earnings-history', compact(
            'earnings', 
            'totalEarnings', 
            'averageEarnings', 
            'monthlyEarnings', 
            'todayEarnings'
        ));
    }
}