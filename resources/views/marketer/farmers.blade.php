@extends('marketer.layout')
@section('title','Farmers')
@section('topbar'){{ $marketer->f_name }} · {{ $marketer->marketer_region }}@endsection
@section('nav')@include('marketer._nav',['active'=>'farmers'])@endsection
@section('content')
<div class="card"><div class="adf-list-row"><div><h1>Farmers</h1><p class="muted">Your assigned farms and onboarding records.</p></div><a class="btn" href="{{ route('marketer.register-farmer') }}">Add farmer</a></div>
<p><a href="{{ route('marketer.backyard-farms') }}">Backyard applications awaiting field checks</a></p>
<form method="get" class="grid"><div class="field"><label for="search">Name or phone</label><input id="search" name="search" value="{{ $filters['search']??'' }}" maxlength="120"></div><div class="field"><label for="status">Approval status</label><select name="status" id="status">@foreach(['all'=>'All farmers','pending'=>'Awaiting approval','active'=>'Active'] as $key=>$label)<option value="{{ $key }}" @selected(($filters['status']??'all')===$key)>{{ $label }}</option>@endforeach</select></div><div class="field"><label>&nbsp;</label><button type="submit">Search</button></div></form></div>
<div class="grid">@forelse($farms as $farm)<article class="card"><h2>{{ $farm->name }}</h2><p>{{ $farm->district ?: $farm->region }}</p><p><span class="badge">{{ $farm->status ? 'Active' : 'Awaiting approval' }}</span> <span class="badge">{{ $farm->marketer_verified ? 'Field checked' : 'Needs field check' }}</span></p><a class="btn secondary" href="{{ route('marketer.farmer',$farm->id) }}">View farmer</a></article>@empty<div class="card">No farmers match your search.</div>@endforelse</div>
{{ $farms->links() }}
<details class="card"><summary>Farmer referral link</summary><p class="small">Share this link with farmers who prefer to apply themselves.</p><input aria-label="Farmer referral link" readonly value="https://aduanefie.com/store-registration?ref={{ urlencode($marketer->marketer_code ?: ('MKT-'.$marketer->id)) }}"></details>
@endsection
