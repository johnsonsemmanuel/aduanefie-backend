@extends('marketer.layout')
@section('title','Overview')
@section('topbar'){{ $marketer->f_name }} · {{ $marketer->marketer_region ?: 'Territory not assigned' }}@endsection
@section('nav')@include('marketer._nav',['active'=>'dashboard'])@endsection
@section('content')
@include('partials.dashboard._page-header',[
 'title'=>'Hello, '.($marketer->f_name ?: 'marketer'), 'subtitle'=>'Plan your field work and follow up with your farmers.',
 'actionsHtml'=>'<a class="btn" href="'.route('marketer.register-farmer').'">Add farmer</a> <a class="btn secondary" href="'.route('marketer.visit-requests',['new'=>1]).'#request-visit">Request regional visit</a>'
])
<div class="adf-attention-grid" aria-label="Work needing attention">
<a class="adf-attention-link" href="{{ route('marketer.farmers',['follow_up'=>'due']) }}"><strong>{{ $workspace['followUpCount']??0 }}</strong><span>Follow-ups due</span></a>
<a class="adf-attention-link" href="{{ route('marketer.visit-requests',['status'=>'needs_information']) }}"><strong>{{ $workspace['needsReplyCount']??0 }}</strong><span>Requests awaiting your reply</span></a>
<a class="adf-attention-link" href="{{ route('marketer.farmers',['field_check'=>'pending']) }}"><strong>{{ $workspace['needsFieldCheck']??0 }}</strong><span>Farms to field-check</span></a>
</div>
@include('partials.dashboard._kpi-grid',['compact'=>true,'colClass'=>'col-6 col-lg-3','items'=>[
 ['label'=>'Assigned farmers','value'=>$summary['stores'],'meta'=>($summary['field_verified_stores']??0).' field checked','href'=>route('marketer.farmers'),'link_label'=>'View farmers'],
 ['label'=>'Backyard applications','value'=>$pendingBackyardCount,'meta'=>'Awaiting field checks','href'=>route('marketer.backyard-farms',['status'=>'pending']),'link_label'=>'Review applications'],
 ['label'=>'Upcoming tours','value'=>$upcomingToursCount,'meta'=>'In your assigned territory','href'=>route('marketer.regional-tours'),'link_label'=>'View schedule'],
 ['label'=>'Eligible earnings','value'=>number_format($summary['eligible'],2).' '.$summary['currency'],'meta'=>'Available to request','href'=>route('marketer.commissions',['status'=>'eligible']),'link_label'=>'View earnings'],
]])
<div class="adf-overview-grid">
<section class="card"><div class="adf-section-heading"><h2>Follow-ups due</h2><a href="{{ route('marketer.farmers',['follow_up'=>'due']) }}">View all</a></div>
@forelse(($workspace['followUps']??collect()) as $followUp)
<div class="adf-record"><div class="adf-record-top"><strong>{{ $followUp->name }}</strong><span class="badge">{{ \Illuminate\Support\Carbon::parse($followUp->follow_up_on)->isToday()?'Today':'Overdue' }}</span></div><p class="small muted">{{ $followUp->notes ?: 'Review the last field check before your visit.' }}</p><a href="{{ route('marketer.farmer',$followUp->store_id) }}">Open farmer record →</a></div>
@empty<p class="muted">No follow-ups due. Record your next follow-up date after a field check.</p>@endforelse</section>
<section class="card"><div class="adf-section-heading"><h2>Upcoming visits</h2><a href="{{ route('marketer.regional-tours') }}">Schedule</a></div>
@forelse(($workspace['nextTours']??collect()) as $tour)<div class="adf-record"><strong>{{ $tour->title }}</strong><p class="small">{{ $tour->start_date->format('j M Y') }} · {{ $tour->venue ?: $tour->region }}</p><a href="{{ route('marketer.regional-tours') }}">View tour and attendance →</a></div>@empty<p class="muted">No upcoming tours in your territory.</p><a href="{{ route('marketer.visit-requests',['new'=>1]) }}">Request a regional visit →</a>@endforelse</section>
<section class="card"><div class="adf-section-heading"><h2>Your farmers</h2><a href="{{ route('marketer.farmers') }}">View all</a></div><p class="small muted">{{ $workspace['awaitingApproval']??0 }} awaiting admin approval</p>
@forelse($stores as $store)<div class="adf-record"><div class="adf-record-top"><strong>{{ $store->name }}</strong><span class="badge">{{ $store->status?'Active':'Awaiting approval' }}</span></div><p class="small muted">{{ $store->district ?: $store->region }} · {{ $store->marketer_verified?'Field checked':'Needs field check' }}</p><a href="{{ route('marketer.farmer',$store->id) }}">View farmer →</a></div>@empty<p class="muted">No farmers assigned yet. Add your first farmer to begin.</p>@endforelse</section>
<section class="card"><div class="adf-section-heading"><h2>Visit requests</h2><a href="{{ route('marketer.visit-requests') }}">View all</a></div>
@forelse(($workspace['visitRequests']??collect()) as $visit)<div class="adf-record"><div class="adf-record-top"><strong>{{ $visit->district }}</strong><span class="badge">{{ ucfirst(str_replace('_',' ',$visit->status)) }}</span></div><p class="small muted">{{ $visit->preferred_from->format('j M') }} – {{ $visit->preferred_to->format('j M Y') }}</p>@if($visit->decision_note)<p class="small">{{ $visit->decision_note }}</p>@endif<a href="{{ route('marketer.visit-requests',['status'=>$visit->status]) }}">{{ $visit->status==='needs_information'?'Reply to team':'View request' }} →</a></div>@empty<p class="muted">No open visit requests. Request a visit when your community is ready.</p>@endforelse</section>
</div>
<section class="card"><div class="adf-section-heading"><h2>Earnings</h2><a href="{{ route('marketer.payouts') }}">Manage payouts →</a></div><div class="adf-earnings-summary">
@foreach(['pending'=>'On hold','in_payout'=>'In payout','paid'=>'Paid to date'] as $key=>$label)<div><span class="small muted">{{ $label }}</span><strong>{{ number_format($summary[$key]??0,2) }} {{ $summary['currency'] }}</strong></div>@endforeach
</div><p class="small muted mt-3 mb-0">Commissions become available after the holding period. Field checks and admin account approval are separate steps.</p></section>
@endsection
