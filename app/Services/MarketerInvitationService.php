<?php
namespace App\Services;
use App\Models\{Admin,MarketerInvitation};
use App\Traits\SmsGateway;
use Illuminate\Support\Facades\{DB,Hash,Mail};
use Illuminate\Support\Str;
class MarketerInvitationService {
 public function issue(Admin $marketer): array {
  abort_unless($marketer->isMarketer(),403);
  $token=Str::random(64);
  $invitation=DB::transaction(function () use ($marketer,$token) {
   Admin::whereKey($marketer->id)->lockForUpdate()->firstOrFail();
   $recent=MarketerInvitation::where('marketer_id',$marketer->id)->whereNull('used_at')->where('created_at','>',now()->subMinute())->whereIn('delivery_status',['pending','sent'])->latest('id')->first();
   if ($recent) return $recent;
   return MarketerInvitation::create(['marketer_id'=>$marketer->id,'token_hash'=>hash('sha256',$token),'expires_at'=>now()->addDay()]);
  });
  if (!hash_equals($invitation->token_hash,hash('sha256',$token))) return ['sent'=>$invitation->delivery_status==='sent','invitation'=>$invitation];
  $url='https://admin.aduanefie.com/marketer-activate/'.$token;
  $body="Set or recover access to your Aduanefie marketer account. Choose your password using this single-use link, valid for 24 hours: {$url}. A security check follows activation. If you did not request this, contact support.";
  $sent=false;
  try { Mail::raw($body,fn($message)=>$message->to($marketer->email)->subject('Activate your Aduanefie marketer account')); $sent=true; } catch (\Throwable $e) { report($e); }
  if ($marketer->phone) { try { $sent=SmsGateway::send($marketer->phone,$body)==='success'||$sent; } catch (\Throwable $e) { report($e); } }
  $invitation->update(['delivery_status'=>$sent?'sent':'failed']);
  return ['sent'=>$sent,'invitation'=>$invitation];
 }
 public function find(string $token): MarketerInvitation {
  return MarketerInvitation::where('token_hash',hash('sha256',$token))->whereNull('used_at')->where('expires_at','>',now())->firstOrFail();
 }
 public function consume(string $token,string $password): Admin {
  $candidate=$this->find($token);
  return DB::transaction(function () use ($token,$password,$candidate) {
   // Use the same account-first lock order as issue(). A successful reset
   // retires every outstanding link, while a resend does not break a link
   // already in transit to the account holder.
   $marketer=Admin::whereKey($candidate->marketer_id)->lockForUpdate()->firstOrFail();
   $item=MarketerInvitation::where('token_hash',hash('sha256',$token))->whereNull('used_at')->where('expires_at','>',now())->lockForUpdate()->firstOrFail();
   abort_unless($marketer->isMarketer(),403);
   $marketer->forceFill(['password'=>Hash::make($password)])->save();
   MarketerInvitation::where('marketer_id',$marketer->id)->whereNull('used_at')->update(['used_at'=>now()]);
   return $marketer;
  });
 }
}
