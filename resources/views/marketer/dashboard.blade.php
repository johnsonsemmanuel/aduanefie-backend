@extends('marketer.layout')
@section('title','Overview')
@section('topbar'){{ $marketer->f_name }} · {{ $marketer->marketer_region ?: 'Territory not assigned' }}@endsection
@section('nav')@include('marketer._nav',['active'=>'dashboard'])@endsection
@section('content')
@include('partials.dashboard._page-header',[
 'title'=>'Overview', 'subtitle'=>'Your farmers, field visits and earnings in one place.',
 'actionsHtml'=>'<a class="btn" href="'.route('marketer.register-farmer').'">Add farmer</a> <a class="btn secondary" href="'.route('marketer.visit-requests',['new'=>1]).'#request-visit">Request regional visit</a>'
])
@include('partials.dashboard._kpi-grid',['compact'=>true,'colClass'=>'col-6 col-lg-3','items'=>[
 ['label'=>'Assigned farmers','value'=>$summary['stores'],'meta'=>($summary['field_verified_stores']??0).' field checked','href'=>route('marketer.farmers'),'link_label'=>'View farmers'],
 ['label'=>'Backyard applications','value'=>$pendingBackyardCount,'meta'=>'Awaiting field checks','href'=>route('marketer.backyard-farms',['status'=>'pending']),'link_label'=>'Review applications'],
 ['label'=>'Upcoming tours','value'=>$upcomingToursCount,'meta'=>'In your assigned territory','href'=>route('marketer.regional-tours'),'link_label'=>'View schedule'],
 ['label'=>'Eligible earnings','value'=>number_format($summary['eligible'],2).' '.$summary['currency'],'meta'=>'Available to request','href'=>route('marketer.commissions',['status'=>'eligible']),'link_label'=>'View earnings'],
]])
<div class="adf-overview-grid"><section class="card"><h2>Your farmers</h2><p class="muted small">A quick look at your assigned farms.</p>
@forelse($stores as $store)
 <div class="adf-list-row"><div><strong>{{ $store->name }}</strong><div class="small muted">{{ $store->district ?: $store->region }} · {{ $store->status ? 'Active' : 'Awaiting approval' }}</div></div><a class="btn secondary" href="{{ route('marketer.farmer',$store->id) }}">View farmer</a></div>
@empty<p>No farmers assigned yet. Add your first farmer to begin.</p>@endforelse
<a href="{{ route('marketer.farmers') }}">View all farmers →</a></section>
<section class="card"><h2>Field operations</h2>
<a class="adf-task-link" href="{{ route('marketer.backyard-farms',['status'=>'pending']) }}"><strong>Backyard field checks</strong><span>{{ $pendingBackyardCount }} applications awaiting a field check</span></a>
<a class="adf-task-link" href="{{ route('marketer.visit-requests') }}"><strong>Visit requests</strong><span>Follow requests and respond to the team's questions.</span></a>
<a class="adf-task-link" href="{{ route('marketer.regional-tours') }}"><strong>Scheduled tours</strong><span>{{ $upcomingToursCount }} {{ $upcomingToursCount === 1 ? 'tour' : 'tours' }} in your territory · manage farmer attendance</span></a>
</section></div>
@endsection
