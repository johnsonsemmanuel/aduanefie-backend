@extends('marketer.layout')
@section('title','Set your password')
@section('content')
<div class="card" style="max-width:460px;margin:32px auto"><h1>Set your marketer password</h1><p>Choose a password. You will complete the required security setup next.</p><form method="post" action="{{ route('marketer.activate.submit',$token) }}">@csrf<div class="field"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div><div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div><button type="submit">Continue to security check</button></form></div>
@endsection
