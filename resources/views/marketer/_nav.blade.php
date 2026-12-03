@php
 $active = $active ?? '';
 $active = ['register'=>'farmers','backyard'=>'farmers','tours'=>'visits','commissions'=>'earnings','payouts'=>'earnings'][$active] ?? $active;
 $currentMarketer = $marketer ?? auth('admin')->user();
 $accessService = app(\App\Services\MarketerAccessService::class);
 $navPendingBackyard = isset($pendingBackyardCount) ? $pendingBackyardCount : ($currentMarketer ? ($accessService->backyardQuery($currentMarketer)?->where('status','pending')->count() ?? 0) : 0);
 $navOpenTours = isset($upcomingToursCount) ? $upcomingToursCount : ($currentMarketer ? ($accessService->tourQuery($currentMarketer)?->whereIn('status',['upcoming','open','in_progress'])->count() ?? 0) : 0);
@endphp
@foreach([
 ['dashboard','marketer.dashboard','Overview'],
 ['farmers','marketer.farmers','Farmers'],
 ['visits','marketer.visit-requests','Visits'],
 ['earnings','marketer.commissions','Earnings'],
 ['account','marketer.account','Account'],
] as [$key,$route,$label])
<a href="{{ route($route) }}" class="{{ $active === $key ? 'active' : '' }}" @if($active === $key) aria-current="page" @endif>{{ $label }}@if($key==='farmers' && $navPendingBackyard > 0)<span class="badge">{{ $navPendingBackyard }}</span>@endif @if($key==='visits' && $navOpenTours > 0)<span class="badge">{{ $navOpenTours }}</span>@endif</a>
@endforeach
