@extends('marketer.layout')
@section('title','Farmers')
@section('topbar'){{ $marketer->f_name }} · {{ $marketer->marketer_region }}@endsection
@section('nav')@include('marketer._nav',['active'=>'farmers'])@endsection
@section('content')
<div class="card"><div class="adf-list-row"><div><h1>Farmers</h1><p class="muted">Your assigned farms and onboarding records.</p></div><a class="btn" href="{{ route('marketer.register-farmer') }}">Add farmer</a></div>
<p><a href="{{ route('marketer.backyard-farms') }}">Backyard applications awaiting field checks</a></p>
@if(collect($filters)->contains(fn($value)=>filled($value) && $value!=='all'))<p><a href="{{ route('marketer.farmers') }}">Clear filters</a></p>@endif
<form method="get" class="grid"><div class="field"><label for="search">Name or phone</label><input id="search" name="search" value="{{ $filters['search']??'' }}" maxlength="120"></div><div class="field"><label for="status">Approval status</label><select name="status" id="status">@foreach(['all'=>'All farmers','pending'=>'Awaiting approval','active'=>'Active'] as $key=>$label)<option value="{{ $key }}" @selected(($filters['status']??'all')===$key)>{{ $label }}</option>@endforeach</select></div><div class="field"><label for="field_check">Field check</label><select id="field_check" name="field_check"><option value="">All field checks</option><option value="pending" @selected(($filters['field_check']??'')==='pending')>Needs field check</option><option value="checked" @selected(($filters['field_check']??'')==='checked')>Field checked</option></select></div><div class="field"><label for="follow_up">Follow-up</label><select name="follow_up" id="follow_up"><option value="">All follow-ups</option><option value="due" @selected(($filters['follow_up']??'')==='due')>Due today or overdue</option></select></div><div class="field"><label>&nbsp;</label><button type="submit">Search</button></div></form></div>
<div class="grid">@forelse($farms as $farm)<article class="card"><h2>{{ $farm->name }}</h2><p>{{ $farm->district ?: $farm->region }}</p><p><span class="badge">{{ $farm->status ? 'Active' : 'Awaiting approval' }}</span> <span class="badge">{{ $farm->marketer_verified ? 'Field checked' : 'Needs field check' }}</span></p><a class="btn secondary" href="{{ route('marketer.farmer',$farm->id) }}">View farmer</a></article>@empty<div class="card">No farmers match your search.</div>@endforelse</div>
{{ $farms->links() }}
<details class="card"><summary>Farmer referral link</summary>@include('partials.dashboard._referral-link')</details>
@endsection
