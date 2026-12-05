<?php
namespace App\Services;
use App\Models\{Admin,RegionalTour,RegionalVisitRequest,RegionalVisitRequestEvent};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class RegionalVisitRequestService {
 public function create(Admin $actor, array $data): RegionalVisitRequest {
  abort_unless($actor->isMarketer(),403);
  $region = \App\Support\MarketerRegions::normalize($actor->marketer_region);
  if (!in_array($region,RegionalTour::GHANA_REGIONS,true)) throw ValidationException::withMessages(['region'=>'Ask your administrator to assign a supported region first.']);
  return DB::transaction(function () use ($actor,$data,$region) {
   // Serialize repeat submissions by this marketer, including distinct form nonces.
   Admin::whereKey($actor->id)->lockForUpdate()->firstOrFail();
   $existing=RegionalVisitRequest::where('request_key',$data['request_key'])->first();
   if ($existing) { abort_unless((int)$existing->marketer_id===(int)$actor->id,403); return $existing; }
   $duplicate=RegionalVisitRequest::where('marketer_id',$actor->id)->where('region',$region)->where('district',$data['district'])->where('purpose',$data['purpose'])->whereDate('preferred_from',$data['preferred_from'])->whereNotIn('status',['cancelled','declined','completed'])->first();
   if ($duplicate) throw ValidationException::withMessages(['request'=>'An open request already covers this community, purpose and start date.']);
   $request=RegionalVisitRequest::create(array_merge(\Illuminate\Support\Arr::only($data,['request_key','district','purpose','farmer_count','crops','preferred_from','preferred_to','meeting_point','notes']), ['marketer_id'=>$actor->id,'region'=>$region,'status'=>'submitted']));
   $request->events()->create(['actor_id'=>$actor->id,'to_status'=>'submitted','note'=>'Request submitted.']);
   return $request;
  });
 }
 public function transition(Admin $actor,int $id,array $data): RegionalVisitRequest {
  abort_unless((int)$actor->role_id===1,403);
  return DB::transaction(function () use ($actor,$id,$data) {
   $request=RegionalVisitRequest::lockForUpdate()->findOrFail($id);
   $to=$data['status']; $from=$request->status;
   if (!in_array($to,RegionalVisitRequest::TRANSITIONS[$from]??[],true)) throw ValidationException::withMessages(['status'=>'This status transition is not allowed.']);
   if (in_array($to,['needs_information','declined','cancelled'],true)&&empty(trim($data['decision_note']??''))) throw ValidationException::withMessages(['decision_note'=>'Explain the decision so the marketer knows what to do next.']);
   if ($to==='scheduled') {
    $tour=RegionalTour::availableForVisitRequests()->find($data['tour_id']??0);
    if (!$tour || \App\Support\MarketerRegions::normalize($tour->region)!==$request->region || !in_array($tour->status,['upcoming','open','in_progress'],true)) throw ValidationException::withMessages(['tour_id'=>'Choose a current or upcoming dated tour in the requested region.']);
    $request->tour_id=$tour->id;
   }
   $request->fill(['status'=>$to,'decision_note'=>$data['decision_note']??null,'reviewed_by'=>$actor->id,'reviewed_at'=>now()])->save();
   $request->events()->create(['actor_id'=>$actor->id,'from_status'=>$from,'to_status'=>$to,'note'=>$data['decision_note']??null]);
   return $request;
  });
 }
}
