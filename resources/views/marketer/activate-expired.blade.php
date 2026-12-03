@extends('marketer.layout')
@section('title','Request a new link')
@section('content')
<div class="card" style="max-width:460px;margin:32px auto"><h1>This link is no longer available</h1><p>It may have expired or already been used. Request a new secure recovery link.</p><a class="btn" href="{{ route('marketer.forgot') }}">Recover account</a><p><a href="{{ route('marketer.login') }}">Back to sign in</a></p></div>
@endsection
