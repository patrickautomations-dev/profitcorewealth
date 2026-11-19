@extends('layouts.dashboard')

@section('page-title', 'Earnings History')
@section('breadcrumb', 'All rewards and profits credited to your account')

@section('dashboard-content')
@include('dashboard.partials.transaction-tabs')

<div class="pa mt" style="padding:22px">
    <div class="sec-h"><div><h2>Profit &amp; Loss History</h2><p>Profits, applied losses and loss reversals</p></div></div>
    <div style="overflow-x:auto">
    <table class="tbl">
        <thead><tr><th>Date</th><th>Source</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($earnings as $e)
            @php
                $isLoss = $e->type === 'loss';
                $isReversal = $e->type === 'loss_reversal';
                $displayAmount = $isLoss ? -abs($e->amount) : ($isReversal ? abs($e->amount) : abs($e->amount));
            @endphp
            <tr>
                <td class="num muted" style="white-space:nowrap">{{ $e->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $e->description ?? ($isLoss ? 'Loss applied' : ($isReversal ? 'Loss reversal' : 'Profit')) }}</td>
                <td class="num {{ $displayAmount < 0 ? 'bad' : ($displayAmount > 0 ? 'ok' : '') }}" style="font-weight:700">{{ $displayAmount >= 0 ? '+' : '' }}${{ number_format(abs($displayAmount), 2) }}</td>
                <td>
                    @if($isLoss)
                        <span class="pill pill-r">● Debited</span>
                    @elseif($isReversal)
                        <span class="pill pill-g">● Reversed</span>
                    @else
                        <span class="pill pill-g">● Credited</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;padding:44px" class="muted">No earnings yet. <a href="{{ route('invest') }}" style="color:var(--acc);font-weight:700">Start staking</a> to earn daily rewards.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <div class="mt">{{ $earnings->links() }}</div>
</div>
@endsection