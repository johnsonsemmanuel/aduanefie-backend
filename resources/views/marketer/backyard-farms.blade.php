@extends('marketer.layout')

@section('title', 'Backyard Farm Verification')

@section('topbar')
    {{ $marketer->f_name }} {{ $marketer->l_name }}<br>
    <span class="small">{{ $marketer->email }}</span>
@endsection

@section('nav')
    @include('marketer._nav', ['active' => 'backyard'])
@endsection

@section('content')
    <div class="card">
        <h1>Backyard Farm Field Verification</h1>
        <p class="muted small" style="margin-top:0;">
            Verify backyard farms in your region after a site or video visit. Verified applications move straight to Admin for store activation and attribute to your marketer account.
        </p>

        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
            @foreach(['pending' => 'Pending', 'verified' => 'Verified', 'approved' => 'Approved', 'rejected' => 'Rejected', 'all' => 'All'] as $key => $label)
                <a class="btn {{ $status === $key ? '' : 'secondary' }}" style="padding:6px 12px;font-size:13px;"
                   href="{{ route('marketer.backyard-farms', ['status' => $key]) }}">{{ $label }}</a>
            @endforeach
        </div>

        @if(count($applications) === 0)
            <p class="muted">No backyard farm applications found for this filter.</p>
        @else
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Farm</th>
                            <th>Applicant</th>
                            <th>Crops &amp; Size</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Field Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                            <tr>
                                <td><strong>{{ $app->farm_name }}</strong><br><span class="small muted">{{ $app->zone?->name ?? '-' }}</span></td>
                                <td>{{ $app->guest_phone ?? '-' }}<br><span class="small muted">{{ $app->guest_email ?? '-' }}</span></td>
                                <td>{{ $app->primary_crops }}<br><span class="small muted">{{ $app->farm_size_acres }} acres</span></td>
                                <td class="small">{{ $app->address }}</td>
                                <td><span class="badge">{{ ucfirst($app->status) }}</span></td>
                                <td>
                                    @if($app->status === 'pending')
                                        @php($verifyId = 'backyard-verify-' . $app->id)
                                        <div style="display:flex;gap:6px;min-width:190px;">
                                            <form id="{{ $verifyId }}_form" data-prevent-repeat method="post" action="{{ route('marketer.backyard-farms.verify', $app->id) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="verify">
                                                <button type="submit" class="new-dynamic-submit-model" data-id="{{ $verifyId }}" data-type="resume" data-note-field="verification_notes" data-confirm-label="Confirm verification" data-title="Verify this farm?" data-text="Confirm that you completed a field visit or video check. This records a field verification and does not activate the store." data-success_btn_text="Confirm verification">Verify farm</button>
                                            </form>
                                            @php($rejectId = 'backyard-reject-' . $app->id)
                                            <form id="{{ $rejectId }}_form" data-prevent-repeat method="post" action="{{ route('marketer.backyard-farms.verify', $app->id) }}">
                                                @csrf
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn secondary new-dynamic-submit-model" data-id="{{ $rejectId }}" data-type="deny" data-note-field="rejection_reason" data-confirm-label="Reject application" data-btn_class="btn-danger" data-2nd_btn_text="Keep pending" data-title="Reject this application?" data-text="The application will be marked as rejected and sent back to the admin review queue.">Reject</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="small muted">{{ $app->verification_notes ?? $app->rejection_reason ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(method_exists($applications, 'links'))
                <div style="margin-top:16px;">{{ $applications->links() }}</div>
            @endif
        @endif
    </div>
@endsection
