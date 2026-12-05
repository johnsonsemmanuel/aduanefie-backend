<?php
namespace App\Http\Controllers;
use App\Models\{RegionalVisitRequest,RegionalTour};
use App\Services\RegionalVisitRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
class RegionalVisitRequestController extends Controller {
 public function index(Request $request) {
  $marketer=Auth::guard('admin')->user();
  $filters=$request->validate(['status'=>['nullable',Rule::in(array_merge(['all'],array_keys(RegionalVisitRequest::TRANSITIONS)))]]);
  $status=$filters['status']??'all';
  $requests=RegionalVisitRequest::where('marketer_id',$marketer->id)->when($status!=='all',fn($q)=>$q->where('status',$status))->with(['tour','events'])->latest('id')->paginate(15)->withQueryString();
  return view('marketer.visit-requests',compact('marketer','requests','status'));
 }
 public function store(Request $request,RegionalVisitRequestService $service) {
  $data=$request->validate(['request_key'=>'required|uuid','district'=>'required|string|max:120','purpose'=>'required|in:onboarding,verification,training,aggregation','farmer_count'=>'required|integer|min:1|max:10000','crops'=>'nullable|string|max:255','preferred_from'=>'required|date|after_or_equal:today','preferred_to'=>'required|date|after_or_equal:preferred_from','meeting_point'=>'required|string|max:255','notes'=>'nullable|string|max:1500']);
  $service->create(Auth::guard('admin')->user(),$data);
  return redirect()->route('marketer.visit-requests')->with('status','Visit request submitted for review. Dates are not confirmed until a tour is scheduled.');
 }
 public function respond(Request $request,int $id) {
  $actor=Auth::guard('admin')->user();
  $data=$request->validate(['notes'=>'required|string|max:1500']);
  \Illuminate\Support\Facades\DB::transaction(function () use ($actor,$id,$data) {
   $item=RegionalVisitRequest::where('marketer_id',$actor->id)->lockForUpdate()->findOrFail($id);
   abort_unless($item->status==='needs_information',409);
   $item->events()->create(['actor_id'=>$actor->id,'from_status'=>'needs_information','to_status'=>'under_review','note'=>$data['notes']]);
   $item->update(['status'=>'under_review']);
  });
  return back()->with('status','Additional information sent for review.');
 }
 public function adminIndex(Request $request) {
  abort_unless((int)Auth::guard('admin')->user()?->role_id===1,403);
  $status=$request->query('status','submitted');
  abort_unless($status==='all'||array_key_exists($status,RegionalVisitRequest::TRANSITIONS),422);
  $requests=RegionalVisitRequest::with(['marketer','tour','events'])->when($status!=='all',fn($q)=>$q->where('status',$status))->latest('id')->paginate(20)->withQueryString();
  $tours=RegionalTour::availableForVisitRequests()->orderBy('start_date')->get();
  return view('admin-views.regional-tours.requests',compact('requests','tours','status'));
 }
 public function adminUpdate(Request $request,int $id,RegionalVisitRequestService $service) {
  abort_unless((int)Auth::guard('admin')->user()?->role_id===1,403);
  $data=$request->validate(['status'=>['required',Rule::in(array_keys(RegionalVisitRequest::TRANSITIONS))],'decision_note'=>'nullable|string|max:1500','tour_id'=>'nullable|integer|exists:regional_tours,id']);
  $service->transition(Auth::guard('admin')->user(),$id,$data);
  return back()->with('status','Visit request updated.');
 }
}
