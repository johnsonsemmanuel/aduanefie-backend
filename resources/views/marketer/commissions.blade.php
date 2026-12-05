@extends('marketer.layout')

@section('title', 'Earnings')

@section('topbar')
    {{ $marketer->f_name }} {{ $marketer->l_name }}
@endsection

@section('nav')
    @include('marketer._nav', ['active' => 'commissions'])
@endsection

@section('content')
    <div class="card">
        <div class="adf-section-heading"><h1>Earnings</h1><a class="btn secondary" href="{{ route('marketer.payouts') }}">View payouts</a></div>
        <p class="muted small">Earnings from delivered orders and onboarding rewards.</p>
        <details><summary>How earnings work</summary><p class="small muted">On hold means the {{ (int) config('marketer.holding_days',14) }}-day holding period has not finished, or a refund is being reviewed. Void means a credit was cancelled or reversed. Payout requests are reviewed before payment.</p></details>

        <div class="grid adf-finance-stats" style="margin-bottom:16px;">
            <div class="stat"><div class="label">On hold</div><div class="value">{{ number_format($summary['pending'], 2) }} {{ $summary['currency'] }}</div></div>
            <div class="stat"><div class="label">Available</div><div class="value">{{ number_format($summary['eligible'], 2) }} {{ $summary['currency'] }}</div></div>
            <div class="stat"><div class="label">In payout</div><div class="value">{{ number_format($summary['in_payout'], 2) }} {{ $summary['currency'] }}</div></div>
            <div class="stat"><div class="label">Paid</div><div class="value">{{ number_format($summary['paid'], 2) }} {{ $summary['currency'] }}</div></div>
        </div>

        <form method="get" action="{{ route('marketer.commissions') }}" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;">
            <div class="field" style="margin-bottom:0;min-width:200px;">
                <label for="status">Filter</label>
                <select name="status" id="status">
                    <option value="">All statuses</option>
                    @foreach(['pending' => 'On hold', 'eligible' => 'Available', 'in_payout' => 'In payout', 'paid' => 'Paid', 'void' => 'Void'] as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Apply</button>
        </form>
    </div>

    <div class="card">
        @if($items->isEmpty())
            <p class="empty">No commissions match this filter.</p>
        @else
            <h2>Commission history</h2>
            @foreach($items as $commission)
            <article class="adf-record">
                <div class="adf-record-top"><strong>{{ number_format($commission->amount,2) }} {{ $commission->currency }}</strong><span class="badge {{ $commission->status }}">{{ ['pending'=>'On hold','eligible'=>'Available','in_payout'=>'In payout','paid'=>'Paid','void'=>'Void'][$commission->status] ?? ucfirst($commission->status) }}</span></div>
                <strong>{{ $commission->store?->name ?: 'Farmer account' }}</strong>
                <p class="small muted">{{ $commission->order_id ? 'Order #'.$commission->order_id : 'Onboarding credit' }} · {{ $commission->created_at?->format('j M Y') }}</p>
                @if($commission->status==='pending' && $commission->eligible_at)<p class="small">Available from {{ $commission->eligible_at->format('j M Y') }}, subject to refunds and account checks.</p>@endif
                <details><summary>Calculation details</summary><dl>@if($commission->type===\App\Models\MarketerCommission::TYPE_BOUNTY)<dt>Onboarding reward</dt><dd>{{ number_format($commission->amount,2) }} {{ $commission->currency }}</dd>@else<dt>Platform commission</dt><dd>{{ number_format($commission->base_amount,2) }} {{ $commission->currency }}</dd><dt>Your share</dt><dd>{{ rtrim(rtrim(number_format($commission->rate,3),'0'),'.') }}%</dd>@endif @if($commission->void_reason)<dt>Reason</dt><dd>{{ $commission->void_reason }}</dd>@endif</dl></details>
            </article>
            @endforeach

            <div class="pager">
                @if($items->previousPageUrl())
                    <a href="{{ $items->previousPageUrl() }}">Previous</a>
                @endif
                <span class="muted small">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</span>
                @if($items->nextPageUrl())
                    <a href="{{ $items->nextPageUrl() }}">Next</a>
                @endif
            </div>
        @endif
    </div>
@endsection
