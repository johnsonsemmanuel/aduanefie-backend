{{-- Keep programme operations together across legacy module sidebars. Route
     permissions remain enforced by controllers; this is navigation only. --}}
@if (auth('admin')->user()?->role_id == 1)
<li class="nav-item"><small class="nav-subtitle">Partners &amp; field operations</small></li>
@php($programmeGroups = [
 ['Farmers & partners', Request::is('admin/marketer') || Request::is('admin/marketer/stores*') || Request::is('admin/marketer-applications*'), [
  ['admin.marketer-applications.index','Applications & accounts'],['admin.marketer.index','Farmer attribution'],
 ]],
 ['Field operations',Request::is('admin/regional-tours*') || Request::is('admin/backyard-farmers*') || Request::is('admin/business-settings/farming-settings*'),[
  ['admin.regional-tours.requests','Visit requests'],['admin.regional-tours.index','Scheduled tours'],['admin.backyard-farmers.index','Backyard farmer approvals'],
 ]],
 ['Marketer earnings',Request::is('admin/marketer/commissions*') || Request::is('admin/marketer/payouts*'),[
  ['admin.marketer.commissions','Commission ledger'],['admin.marketer.payouts','Payout approvals'],
 ]],
])
@foreach($programmeGroups as [$label,$open,$links])
<li class="nav-item"><details @if($open) open @endif><summary class="nav-link" style="cursor:pointer;min-height:44px;">{{ $label }}</summary>
@foreach($links as [$route,$title])<a class="nav-link pl-5" href="{{ route($route) }}">{{ $title }}</a>@endforeach
@if($label==='Field operations')<a class="nav-link pl-5" href="{{ url('/admin/business-settings/farming-settings') }}">Programme settings</a>@endif
</details></li>
@endforeach
@endif
