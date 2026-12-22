@extends('marketer.layout')

@section('title', 'Remote marketer workspace')

@section('topbar')
    {{ $marketer->f_name }} {{ $marketer->l_name }}
    @if(!empty($marketer->marketer_region)) <span class="badge">{{ $marketer->marketer_region }}</span> @endif
    <br><span class="small">{{ $marketer->email }}</span>
@endsection

@section('content')
    <div id="partner-workspace"
         data-csrf="{{ csrf_token() }}"
         data-api="{{ route('marketer.workspace.data') }}"
         data-store-verify="{{ route('marketer.stores.verify', ['storeId' => '__ID__']) }}"
         data-tour-status="{{ route('marketer.regional-tours.status', ['id' => '__ID__']) }}"
         data-visit-request="{{ route('marketer.visit-requests.store') }}"
         data-farmer-url="https://aduanefie.com/#/farmer-application?ref={{ urlencode($marketer->marketer_code ?: ('MKT-' . $marketer->id)) }}"
         data-payout-url="{{ route('marketer.payouts.request') }}"
         data-regional-url="{{ route('marketer.regional-tours') }}">
        <div class="partner-workspace">
            <aside class="partner-workspace__nav" aria-label="Remote marketer navigation">
                <div class="partner-workspace__brand"><img src="{{ asset('marketplace-next/assets/aduanefie-logo.png') }}" alt="Aduanefie"><span>Remote marketer</span></div>
                <nav>
                    <a href="#overview" data-screen="overview">Overview</a>
                    <a href="#farmers" data-screen="farmers">Farmers</a>
                    <a href="#visits" data-screen="visits">Regional visits</a>
                    <a href="#earnings" data-screen="earnings">Earnings</a>
                </nav>
                <form method="post" action="{{ route('marketer.logout') }}">@csrf<button class="btn btn-outline full" type="submit">Sign out</button></form>
            </aside>
            <main class="partner-workspace__main" id="partner-workspace-main" tabindex="-1" aria-live="polite">
                <div class="loading-state" role="status">Loading your marketer workspace…</div>
            </main>
        </div>
    </div>
    <script src="{{ asset('marketplace-next/marketer-workspace.js') }}" defer></script>
@endsection
