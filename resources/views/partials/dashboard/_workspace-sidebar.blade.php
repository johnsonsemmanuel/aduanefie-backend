<a aria-label="Aduanefie overview" class="adf-workspace-brand" href="{{ route('marketer.dashboard') }}"><img class="adf-brand-mark" src="{{ $store_logo_url }}" alt=""><span>Aduanefie<small>Remote marketer</small></span></a>
<div class="adf-sidebar-label">Workspace</div>
<nav class="adf-workspace-nav" aria-label="Marketer workspace navigation">{!! $navigation !!}</nav>
<div class="adf-sidebar-footer">
    <span class="small muted">Assigned territory</span>
    <strong>{{ $marketer->marketer_region ?: 'Not assigned' }}</strong>
    <form method="post" action="{{ route('marketer.logout') }}">@csrf<button class="secondary" type="submit"><i class="tio-sign-out" aria-hidden="true"></i> Sign out</button></form>
</div>
