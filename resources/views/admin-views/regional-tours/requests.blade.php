@extends('layouts.admin.app')
@section('title','Regional visit requests')
@push('css_or_js')
<style>
    .adf-visit-requests .adf-request-filter { display:flex; align-items:end; gap:.75rem; max-width:680px; }
    .adf-visit-requests .adf-request-filter__field { flex:1; min-width:0; }
    .adf-visit-requests .adf-request-card__heading { display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; }
    .adf-visit-requests .adf-request-card__heading h2 { margin:0; font-size:1.1rem; }
    .adf-visit-requests .adf-request-card__meta { display:flex; flex-wrap:wrap; gap:.35rem .9rem; color:#69736a; font-size:.9rem; margin:.5rem 0 1rem; }
    .adf-visit-requests .adf-request-details { border-top:1px solid #ecefe9; padding-top:.8rem; margin-bottom:1rem; }
    .adf-visit-requests .adf-decision-form { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1.35fr); gap:.75rem; border-top:1px solid #ecefe9; padding-top:1rem; }
    .adf-visit-requests .adf-decision-form__field { min-width:0; }
    .adf-visit-requests .adf-decision-form__note { grid-column:1 / -1; }
    .adf-visit-requests .adf-decision-form__actions { grid-column:1 / -1; display:flex; justify-content:flex-end; }
    .adf-visit-requests .adf-request-card details { border-top:1px solid #ecefe9; padding-top:.75rem; }
    @media (max-width: 767px) {
        .adf-visit-requests .adf-request-filter { align-items:stretch; flex-direction:column; }
        .adf-visit-requests .adf-decision-form { grid-template-columns:1fr; }
        .adf-visit-requests .adf-decision-form__note,
        .adf-visit-requests .adf-decision-form__actions { grid-column:auto; }
        .adf-visit-requests .adf-request-card__heading { align-items:flex-start; flex-direction:column; gap:.4rem; }
    }
</style>
@endpush
@section('content')
<div class="content container-fluid adf-visit-requests">
    @include('partials.dashboard._page-header',[
        'title'=>'Regional visit requests',
        'subtitle'=>'Review field visit requests from remote marketers and track each decision.',
        'actionsHtml'=>'<a class="btn btn-outline-primary" href="'.route('admin.regional-tours.index').'">Manage scheduled tours</a>'
    ])
    @if(session('status'))<div class="alert alert-success" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

    <form method="get" class="adf-request-filter mb-4">
        <div class="adf-request-filter__field">
            <label for="status-filter">Request status</label>
            <select id="status-filter" name="status" class="form-control">
                @foreach(['all'=>[]]+\App\Models\RegionalVisitRequest::TRANSITIONS as $key=>$unused)
                    <option value="{{ $key }}" @selected($status===$key)>{{ ucfirst(str_replace('_',' ',$key)) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Filter requests</button>
    </form>

    @forelse($requests as $item)
        <article class="card p-3 mb-3 adf-request-card">
            <div class="adf-request-card__heading">
                <h2>{{ $item->region }} · {{ $item->district }}</h2>
                <span class="badge badge-soft-dark">{{ ucfirst(str_replace('_',' ',$item->status)) }}</span>
            </div>
            <div class="adf-request-card__meta">
                <span>Requested by {{ $item->marketer?->f_name }} {{ $item->marketer?->l_name }}</span>
                <span>{{ ucfirst($item->purpose) }}</span>
                <span>{{ $item->farmer_count }} farmers</span>
                <span>{{ $item->preferred_from->format('j M Y') }} – {{ $item->preferred_to->format('j M Y') }}</span>
                <span>{{ $item->meeting_point }}</span>
            </div>
            @if($item->crops || $item->notes)
                <div class="adf-request-details">
                    @if($item->crops)<p class="mb-1"><strong>Crops:</strong> {{ $item->crops }}</p>@endif
                    @if($item->notes)<p class="mb-0">{{ $item->notes }}</p>@endif
                </div>
            @endif

            @if(count(\App\Models\RegionalVisitRequest::TRANSITIONS[$item->status]??[]))
                <form method="post" action="{{ route('admin.regional-tours.requests.update',$item->id) }}" class="adf-decision-form">
                    @csrf
                    <div class="adf-decision-form__field">
                        <label for="decision-{{ $item->id }}">Next status</label>
                        <select id="decision-{{ $item->id }}" name="status" class="form-control">
                            @foreach(\App\Models\RegionalVisitRequest::TRANSITIONS[$item->status] as $next)
                                <option value="{{ $next }}">{{ ucfirst(str_replace('_',' ',$next)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="adf-decision-form__field">
                        <label for="tour-{{ $item->id }}">Scheduled tour <span class="text-muted font-weight-normal">(required when scheduling)</span></label>
                        <select id="tour-{{ $item->id }}" name="tour_id" class="form-control">
                            <option value="">Choose a scheduled tour</option>
                            @foreach($tours->filter(fn($tour)=>preg_replace('/\s+Region$/i','',$tour->region)===$item->region) as $tour)
                                <option value="{{ $tour->id }}">{{ $tour->title }} · {{ optional($tour->start_date)->format('j M Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="adf-decision-form__field adf-decision-form__note">
                        <label for="note-{{ $item->id }}">Decision / next action</label>
                        <textarea id="note-{{ $item->id }}" class="form-control" name="decision_note" rows="2" maxlength="1500"></textarea>
                    </div>
                    <div class="adf-decision-form__actions">
                        <button class="btn btn-primary" type="submit">Update request</button>
                    </div>
                </form>
            @endif
            <details class="mt-3">
                <summary>Decision history</summary>
                @foreach($item->events as $event)
                    <p class="mt-2 mb-1">{{ $event->created_at }} · {{ ucfirst(str_replace('_',' ',$event->to_status)) }} · {{ $event->note }}</p>
                @endforeach
            </details>
        </article>
    @empty
        <div class="card p-3">No requests match this status.</div>
    @endforelse
    {{ $requests->links() }}
</div>
@endsection
