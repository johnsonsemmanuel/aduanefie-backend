@extends('marketer.layout')
@section('title','Overview')
@section('topbar'){{ $marketer->f_name }} · {{ $marketer->marketer_region ?: 'Territory not assigned' }}@endsection
@section('nav')@include('marketer._nav',['active'=>'dashboard'])@endsection
@section('content')
@include('partials.dashboard._page-header',[
 'title'=>'Your field workspace', 'subtitle'=>'Manage farmers, plan regional visits and track your earnings.',
 'actionsHtml'=>'<a class="btn" href="'.route('marketer.register-farmer').'">Add farmer</a> <a class="btn secondary" href="'.route('marketer.visit-requests',['new'=>1]).'#request-visit">Request regional visit</a>'
])
@include('partials.dashboard._kpi-grid',['compact'=>true,'colClass'=>'col-6 col-lg-3','items'=>[
 ['label'=>'Assigned farmers','value'=>$summary['stores'],'meta'=>($summary['field_verified_stores']??0).' field checked'],
 ['label'=>'Backyard applications','value'=>$pendingBackyardCount,'meta'=>'Awaiting field checks'],
 ['label'=>'Upcoming tours','value'=>$upcomingToursCount,'meta'=>'In your assigned territory'],
 ['label'=>'Eligible earnings','value'=>number_format($summary['eligible'],2).' '.$summary['currency'],'meta'=>'See Earnings for commission and payout details'],
]])
<div class="card"><h2>Farmers at a glance</h2><p class="muted">A short list of your assigned farms. Use Farmers to search the full list.</p>
@forelse($stores as $store)
 <div class="adf-list-row"><div><strong>{{ $store->name }}</strong><div class="small muted">{{ $store->district ?: $store->region }} · {{ $store->status ? 'Active' : 'Awaiting approval' }}</div></div><a class="btn secondary" href="{{ route('marketer.farmer',$store->id) }}">View farmer</a></div>
@empty<p>No farmers assigned yet. Add your first farmer to begin.</p>@endforelse
<a href="{{ route('marketer.farmers') }}">View all farmers</a></div>
<div class="grid"><a class="card" href="{{ route('marketer.backyard-farms') }}"><h2>Field verification</h2><p>Review backyard applications assigned to your territory.</p></a><a class="card" href="{{ route('marketer.regional-tours') }}"><h2>Scheduled visits</h2><p>Check tour dates and update farmer attendance.</p></a></div>
@endsection
