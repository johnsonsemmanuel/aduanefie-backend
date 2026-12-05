@php
 $active = $active ?? '';
 $active = ['register'=>'farmers','backyard'=>'farmers','tours'=>'visits','commissions'=>'earnings','payouts'=>'earnings'][$active] ?? $active;
 $currentMarketer = $marketer ?? auth('admin')->user();
 $accessService = app(\App\Services\MarketerAccessService::class);
 $navPendingBackyard = isset($pendingBackyardCount) ? $pendingBackyardCount : ($currentMarketer ? ($accessService->backyardQuery($currentMarketer)?->where('status','pending')->count() ?? 0) : 0);
 $navOpenTours = isset($upcomingToursCount) ? $upcomingToursCount : ($currentMarketer ? ($accessService->tourQuery($currentMarketer)?->availableForVisitRequests()->count() ?? 0) : 0);
@endphp
@foreach([
 ['dashboard','marketer.dashboard','Overview','tio-home-vs-1-outlined'],
 ['farmers','marketer.farmers','Farmers','tio-group-senior'],
 ['visits','marketer.visit-requests','Visits','tio-calendar'],
 ['earnings','marketer.commissions','Earnings','tio-wallet'],
 ['account','marketer.account','Account','tio-user-outlined'],
] as [$key,$route,$label,$icon])
<a href="{{ route($route) }}" title="{{ $label }}" aria-label="{{ $label }}" class="adf-nav-link {{ $active === $key ? 'active' : '' }}" @if(request()->routeIs($route)) aria-current="page" @endif><i class="{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>@if($key==='farmers' && $navPendingBackyard > 0)<span class="badge" aria-label="{{ $navPendingBackyard }} pending backyard applications">{{ $navPendingBackyard }}</span>@endif @if($key==='visits' && $navOpenTours > 0)<span class="badge" aria-label="{{ $navOpenTours }} upcoming tours">{{ $navOpenTours }}</span>@endif</a>
@if($active === $key && in_array($key,['farmers','visits','earnings'],true))
<div class="adf-nav-children">
@foreach([
 'farmers'=>[['marketer.register-farmer','Add farmer'],['marketer.backyard-farms','Backyard applications']],
 'visits'=>[['marketer.regional-tours','Scheduled tours']],
 'earnings'=>[['marketer.payouts','Payouts']],
][$key] as [$childRoute,$childLabel])
<a href="{{ route($childRoute) }}" @if(request()->routeIs($childRoute, $childRoute.'.*')) class="current" aria-current="page" @endif>{{ $childLabel }}</a>
@endforeach
</div>
@endif
@endforeach
