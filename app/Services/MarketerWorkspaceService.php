<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\RegionalVisitRequest;
use App\Models\Store;
use App\Scopes\ZoneScope;
use Illuminate\Support\Facades\DB;

class MarketerWorkspaceService
{
    public function overview(Admin $marketer): array
    {
        abort_unless($marketer->isMarketer(), 403);
        $farms = Store::withoutGlobalScope(ZoneScope::class)->where('marketer_id', $marketer->id);
        $followUps = $this->dueFollowUpsFor($marketer);
        $requests = RegionalVisitRequest::where('marketer_id', $marketer->id);
        $tours = app(MarketerAccessService::class)->tourQuery($marketer)?->availableForVisitRequests();

        return [
            'awaitingApproval' => (clone $farms)->where('status', 0)->count(),
            'needsFieldCheck' => (clone $farms)->where('marketer_verified', false)->count(),
            'followUpCount' => (clone $followUps)->count(),
            'followUps' => (clone $followUps)->orderBy('checks.follow_up_on')->limit(4)
                ->get(['checks.store_id', 'checks.follow_up_on', 'checks.notes', 'stores.name']),
            'needsReplyCount' => (clone $requests)->where('status', 'needs_information')->count(),
            // Scheduled requests are represented by their tour in "Upcoming visits".
            // Keep this panel for requests that still need a decision or reply.
            'visitRequests' => (clone $requests)->whereIn('status', ['needs_information', 'submitted', 'under_review', 'approved'])
                ->orderByRaw("CASE WHEN status = 'needs_information' THEN 0 ELSE 1 END")
                ->latest('id')->limit(3)->get(),
            'nextTours' => $tours ? (clone $tours)->orderBy('start_date')->limit(3)->get() : collect(),
            'upcomingToursCount' => $tours ? (clone $tours)->count() : 0,
        ];
    }
    public function dueFollowUpsFor(Admin $marketer)
    {
        // Only the latest observation owns a farm's current follow-up date.
        return DB::table('farmer_field_checks as checks')
            ->join('stores', 'stores.id', '=', 'checks.store_id')
            ->where('stores.marketer_id', $marketer->id)
            ->whereNotNull('checks.follow_up_on')
            ->whereDate('checks.follow_up_on', '<=', today()->toDateString())
            ->whereNotExists(function ($newer) {
                $newer->selectRaw('1')->from('farmer_field_checks as newer')
                    ->whereColumn('newer.store_id', 'checks.store_id')->whereColumn('newer.id', '>', 'checks.id');
            });
    }

}
