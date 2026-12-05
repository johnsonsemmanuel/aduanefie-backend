@extends('marketer.layout')
@section('title','Account')
@section('topbar'){{ $marketer->f_name }}@endsection
@section('nav')@include('marketer._nav',['active'=>'account'])@endsection
@section('content')
<div class="card"><h1>Account</h1><p>{{ $marketer->email }}</p><p>Assigned territory: {{ $marketer->marketer_region ?: 'Contact your administrator for assignment' }}</p><p class="muted">Contact your administrator to change your territory or payout identity.</p></div>
<div class="card"><h2>Farmer referral link</h2>@include('partials.dashboard._referral-link')</div>
<div class="card"><h2>Update password</h2><form method="post" action="{{ route('marketer.password.update') }}">@csrf
<div class="field"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" autocomplete="current-password" required></div>
<div class="field"><label for="new_password">New password</label><input id="new_password" type="password" name="new_password" minlength="8" autocomplete="new-password" required></div>
<div class="field"><label for="new_password_confirmation">Confirm new password</label><input id="new_password_confirmation" type="password" name="new_password_confirmation" minlength="8" autocomplete="new-password" required></div><button type="submit">Update password</button></form></div>
<form method="post" action="{{ route('marketer.logout') }}">@csrf<button class="secondary" type="submit">Sign out</button></form>
@endsection
