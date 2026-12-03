<?php
namespace App\Http\Controllers;
use App\Services\{AdminMfaService,MarketerInvitationService};
use Illuminate\Http\Request;
class MarketerInvitationController extends Controller {
 public function show(string $token,MarketerInvitationService $service) {
  try { $service->find($token); } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) { return response()->view('marketer.activate-expired',[],410)->header('Cache-Control','no-store')->header('Referrer-Policy','no-referrer'); }
  return response()->view('marketer.activate',compact('token'))->header('Referrer-Policy','no-referrer')->header('Cache-Control','no-store');
 }
 public function activate(Request $request,string $token,MarketerInvitationService $service,AdminMfaService $mfa) {
  $data=$request->validate(['password'=>'required|string|min:8|confirmed']);
  try { $marketer=$service->consume($token,$data['password']); }
  catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) { return redirect()->route('marketer.forgot')->withErrors(['activation'=>'This link expired or was already used. Request a new link.']); }
  $mode=$mfa->begin($request,$marketer,false);
  return redirect()->route($mode===AdminMfaService::MODE_SETUP?'marketer.mfa.setup':'marketer.mfa.challenge');
 }
}
