<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\{Admin,RegionalTour,RegionalVisitRequest,MarketerInvitation};
use App\Services\{RegionalVisitRequestService,MarketerInvitationService,MarketerAccessService,MarketerCommissionService};
use App\Http\Controllers\{MarketerPortalController,RegionalVisitRequestController};
use Illuminate\Support\Facades\{Schema,DB,Auth,Hash,Mail,Http};
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MarketerWorkspaceTest extends TestCase {
 protected function setUp(): void {
  parent::setUp(); Model::unguard();
  Schema::create('business_settings',function(Blueprint $t){$t->id();$t->string('key');$t->text('value')->nullable();$t->timestamps();});
  Schema::create('cache',function(Blueprint $t){$t->string('key')->primary();$t->text('value');$t->integer('expiration');});
  Schema::create('admins',function(Blueprint $t){$t->id();$t->string('f_name')->nullable();$t->string('l_name')->nullable();$t->string('email')->nullable();$t->string('phone')->nullable();$t->string('password')->nullable();$t->integer('role_id');$t->string('marketer_region')->nullable();$t->text('two_factor_secret')->nullable();$t->text('two_factor_recovery_codes')->nullable();$t->timestamp('two_factor_confirmed_at')->nullable();$t->bigInteger('two_factor_last_step')->nullable();$t->timestamps();});
  Schema::create('regional_tours',function(Blueprint $t){$t->id();$t->string('title')->nullable();$t->string('region');$t->string('status');$t->date('start_date')->nullable();$t->date('end_date')->nullable();$t->integer('lead_marketer_id')->nullable();$t->string('venue')->nullable();$t->timestamps();});
  Schema::create('stores',function(Blueprint $t){$t->id();$t->string('name');$t->integer('marketer_id');$t->boolean('status')->default(0);$t->boolean('marketer_verified')->default(0);$t->timestamp('marketer_verified_at')->nullable();$t->string('cultivation_status')->nullable();$t->date('next_harvest_date')->nullable();$t->text('marketer_verification_notes')->nullable();$t->timestamps();});
  Schema::create('items',function(Blueprint $t){$t->id();$t->integer('store_id');$t->boolean('marketer_verified')->default(0);});
  Schema::create('translations',function(Blueprint $t){$t->id();$t->string('translationable_type');$t->integer('translationable_id');$t->string('locale');$t->string('key');$t->text('value');});
  Schema::create('storages',function(Blueprint $t){$t->id();$t->string('data_type');$t->integer('data_id');$t->string('key')->nullable();$t->string('value');$t->timestamps();});
  (require database_path('migrations/2026_12_03_000001_create_regional_visit_requests.php'))->up();
 }
 protected function tearDown(): void { Model::reguard(); parent::tearDown(); }
 private function actor(int $role=5,string $region='Ashanti Region'): Admin { return Admin::create(['f_name'=>'Test Partner','email'=>Str::uuid().'@example.test','password'=>Hash::make('fixture-password'),'role_id'=>$role,'marketer_region'=>$region]); }
 private function data(): array { return ['request_key'=>(string)Str::uuid(),'district'=>'Ejura','purpose'=>'onboarding','farmer_count'=>20,'preferred_from'=>now()->addWeek()->toDateString(),'preferred_to'=>now()->addWeeks(2)->toDateString(),'meeting_point'=>'Community centre']; }
 private function portal(): MarketerPortalController { $service=\Mockery::mock(MarketerCommissionService::class);$service->shouldReceive('creditBounty')->andReturn(false);return new MarketerPortalController($service,new MarketerAccessService()); }
 public function test_request_is_owned_normalized_and_repeat_submission_is_idempotent(): void {
  $actor=$this->actor();$service=new RegionalVisitRequestService();$data=$this->data();
  $item=$service->create($actor,$data+['marketer_id'=>999,'region'=>'Volta','status'=>'approved']);
  $this->assertSame($actor->id,(int)$item->marketer_id);$this->assertSame('Ashanti',$item->region);$this->assertSame('submitted',$item->status);
  $this->assertSame($item->id,$service->create($actor,$data)->id);$this->assertSame(1,$item->events()->count());
  $this->expectException(ValidationException::class);$service->create($actor,array_replace($data,['request_key'=>(string)Str::uuid()]));
 }
 public function test_marketer_cannot_review_requests_or_reuse_another_marketers_nonce(): void {
  $a=$this->actor();$b=$this->actor();$s=new RegionalVisitRequestService();$data=$this->data();$item=$s->create($a,$data);
  try {$s->create($b,$data);$this->fail('Nonce ownership not checked');} catch(HttpException $e){$this->assertSame(403,$e->getStatusCode());}
  $this->expectException(HttpException::class);$s->transition($a,$item->id,['status'=>'approved']);
 }
 public function test_review_schedule_and_completion_preserve_history_and_require_correct_tour(): void {
  $s=new RegionalVisitRequestService();$item=$s->create($this->actor(),$this->data());$admin=$this->actor(1);
  $s->transition($admin,$item->id,['status'=>'under_review']);$s->transition($admin,$item->id,['status'=>'approved']);
  $wrong=RegionalTour::create(['region'=>'Volta','status'=>'open','start_date'=>now()->addWeek()]);
  try{$s->transition($admin,$item->id,['status'=>'scheduled','tour_id'=>$wrong->id]);$this->fail('Wrong region accepted');}catch(ValidationException $e){$this->assertArrayHasKey('tour_id',$e->errors());}
  $tour=RegionalTour::create(['title'=>'Ejura visit','region'=>'Ashanti','status'=>'open','start_date'=>now()->addWeek()]);
  $s->transition($admin,$item->id,['status'=>'scheduled','tour_id'=>$tour->id]);$done=$s->transition($admin,$item->id,['status'=>'completed']);
  $this->assertSame($tour->id,(int)$done->tour_id);$this->assertSame('completed',$done->status);$this->assertSame(5,$done->events()->count());
  $this->expectException(ValidationException::class);$s->transition($admin,$item->id,['status'=>'approved']);
 }
 public function test_scheduling_rejects_expired_tours_but_allows_an_ongoing_multiday_visit(): void {
  $s=new RegionalVisitRequestService();$item=$s->create($this->actor(),$this->data());$admin=$this->actor(1);
  $s->transition($admin,$item->id,['status'=>'approved']);
  $expired=RegionalTour::create(['region'=>'Ashanti','status'=>'open','start_date'=>today()->subDays(2),'end_date'=>today()->subDay()]);
  $single=RegionalTour::create(['region'=>'Ashanti','status'=>'open','start_date'=>today()->subDay()]);
  foreach([$expired->id,$single->id,null] as $id) {
   try{$s->transition($admin,$item->id,['status'=>'scheduled','tour_id'=>$id]);$this->fail('Unavailable tour accepted');}
   catch(ValidationException $e){$this->assertArrayHasKey('tour_id',$e->errors());}
  }
  $this->assertSame('approved',$item->fresh()->status);$this->assertSame(2,$item->events()->count());
  $ongoing=RegionalTour::create(['region'=>'Ashanti Region','status'=>'in_progress','start_date'=>today()->subDay(),'end_date'=>today()->addDay()]);
  $this->assertSame([$ongoing->id],RegionalTour::availableForVisitRequests()->pluck('id')->all());
  $this->assertSame('scheduled',$s->transition($admin,$item->id,['status'=>'scheduled','tour_id'=>$ongoing->id])->status);
 }
 public function test_information_requests_require_reason_and_only_owner_can_reply(): void {
  $a=$this->actor();$b=$this->actor();$s=new RegionalVisitRequestService();$item=$s->create($a,$this->data());$admin=$this->actor(1);
  try{$s->transition($admin,$item->id,['status'=>'needs_information']);$this->fail('Missing decision accepted');}catch(ValidationException $e){$this->assertArrayHasKey('decision_note',$e->errors());}
  $s->transition($admin,$item->id,['status'=>'needs_information','decision_note'=>'Confirm meeting point']);Auth::guard('admin')->setUser($b);
  $controller=new RegionalVisitRequestController();
  try{$controller->respond(Request::create('/','POST',['notes'=>'A reply']),$item->id);$this->fail('Other marketer replied');}catch(ModelNotFoundException $e){$this->assertSame('needs_information',$item->fresh()->status);}
  Auth::guard('admin')->setUser($a);$controller->respond(Request::create('/','POST',['notes'=>'The community hall']),$item->id);
  $this->assertSame('under_review',$item->fresh()->status);$this->assertSame(3,$item->events()->count());
 }
 public function test_missing_territory_cannot_request_a_visit(): void {
  $this->expectException(ValidationException::class);(new RegionalVisitRequestService())->create($this->actor(5,''),$this->data());
 }
 public function test_farmer_detail_and_field_checks_are_attributed_and_never_verify_products(): void {
  $a=$this->actor();$b=$this->actor();Auth::guard('admin')->setUser($a);
  $own=DB::table('stores')->insertGetId(['name'=>'Own farm','marketer_id'=>$a->id]);$other=DB::table('stores')->insertGetId(['name'=>'Other farm','marketer_id'=>$b->id]);
  DB::table('items')->insert(['store_id'=>$own,'marketer_verified'=>false]);
  $portal=$this->portal();
  try{$portal->farmer($other);$this->fail('Other farmer read');}catch(ModelNotFoundException $e){$this->assertSame($own,$portal->farmer($own)->getData()['farm']->id);}
  try{$portal->verifyStore(Request::create('/','POST',['notes'=>'Unwanted update']),$other);$this->fail('Other farmer updated');}catch(ModelNotFoundException $e){$this->assertSame(0,DB::table('farmer_field_checks')->count());}
  $portal->verifyStore(Request::create('/','POST',['notes'=>'Observed growing maize','cultivation_status'=>'farming','follow_up_on'=>now()->addWeek()->toDateString()]),$own);
  $this->assertSame(1,(int)DB::table('stores')->where('id',$own)->value('marketer_verified'));
  $this->assertSame(0,(int)DB::table('items')->where('store_id',$own)->value('marketer_verified'));
  $this->assertSame(1,DB::table('farmer_field_checks')->where('store_id',$own)->count());
  $this->assertSame('Observed growing maize',DB::table('farmer_field_checks')->value('notes'));
 }
 public function test_backyard_rejection_saves_the_reason_entered_by_the_marketer(): void {
  Schema::create('backyard_farm_applications',function(Blueprint $t){$t->id();$t->integer('marketer_id')->nullable();$t->string('zone_id')->nullable();$t->string('farm_name');$t->string('status');$t->integer('verified_by')->nullable();$t->timestamp('verified_at')->nullable();$t->text('verification_notes')->nullable();$t->text('rejection_reason')->nullable();$t->timestamps();});
  $marketer=$this->actor();Auth::guard('admin')->setUser($marketer);
  $id=DB::table('backyard_farm_applications')->insertGetId(['marketer_id'=>$marketer->id,'farm_name'=>'Demo backyard plot','status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
  $this->portal()->verifyBackyardFarm(Request::create('/','POST',['action'=>'reject','rejection_reason'=>'No access to the site was arranged.']),$id);
  $application=DB::table('backyard_farm_applications')->where('id',$id)->first();
  $this->assertSame('rejected',$application->status);$this->assertSame('No access to the site was arranged.',$application->rejection_reason);
 }
 public function test_backyard_application_resolves_its_preloaded_zone(): void {
  Schema::create('zones',function(Blueprint $t){$t->id();$t->string('name');$t->boolean('status')->default(1);$t->timestamps();});
  Schema::create('backyard_farm_applications',function(Blueprint $t){$t->id();$t->string('farm_name')->nullable();$t->string('zone_id')->nullable();$t->integer('marketer_id')->nullable();$t->string('status')->default('pending');$t->timestamps();});
  DB::table('zones')->insert(['id'=>4,'name'=>'Ashanti','status'=>1]);
  $application=\App\Models\BackyardFarmApplication::create(['farm_name'=>'Demo zone link','zone_id'=>'4','status'=>'pending']);
  $this->assertSame('Ashanti',$application->zone->name);
 }
 public function test_activation_tokens_are_hashed_single_use_and_expire(): void {
  $actor=$this->actor();$token=Str::random(64);$invite=MarketerInvitation::create(['marketer_id'=>$actor->id,'token_hash'=>hash('sha256',$token),'expires_at'=>now()->addHour()]);$s=new MarketerInvitationService();
  $s->consume($token,'a-new-fixture-password');$this->assertNotNull($invite->fresh()->used_at);$this->assertTrue(Hash::check('a-new-fixture-password',$actor->fresh()->password));
  try{$s->consume($token,'second-change');$this->fail('Token replay');}catch(ModelNotFoundException $e){$this->assertTrue(Hash::check('a-new-fixture-password',$actor->fresh()->password));}
  $expired=Str::random(64);MarketerInvitation::create(['marketer_id'=>$actor->id,'token_hash'=>hash('sha256',$expired),'expires_at'=>now()->subMinute()]);
  $this->expectException(ModelNotFoundException::class);$s->consume($expired,'unwanted-change');
 }
 public function test_invitation_delivery_is_recorded_without_exposing_password_or_reissuing_immediately(): void {
  $actor=$this->actor();Mail::fake();$s=new MarketerInvitationService();$first=$s->issue($actor);$second=$s->issue($actor);
  $this->assertTrue($first['sent']);$this->assertSame('sent',$first['invitation']->fresh()->delivery_status);$this->assertSame($first['invitation']->id,$second['invitation']->id);$this->assertSame(1,MarketerInvitation::count());
 }
 public function test_invitation_delivery_failure_is_visible_and_retryable(): void {
  $actor=$this->actor();Mail::shouldReceive('raw')->once()->andThrow(new \RuntimeException('provider fixture failure'));
  $first=(new MarketerInvitationService())->issue($actor);$this->assertFalse($first['sent']);$this->assertSame('failed',$first['invitation']->fresh()->delivery_status);
 }
 public function test_marketer_invitation_delivery_uses_the_configured_sms_provider_without_external_sends(): void {
  Schema::create('addon_settings',function(Blueprint $t){$t->id();$t->string('key_name');$t->string('settings_type');$t->string('mode')->nullable();$t->text('live_values')->nullable();$t->text('test_values')->nullable();$t->timestamps();});
  DB::table('addon_settings')->insert(['key_name'=>'intekhost','settings_type'=>'sms_config','mode'=>'live','live_values'=>json_encode(['status'=>1,'api_key'=>'synthetic-key','api_url'=>'https://sms.test/send','sender_id'=>226]),'created_at'=>now(),'updated_at'=>now()]);
  $actor=$this->actor();$actor->phone='+233241234567';$actor->save();Mail::fake();Http::fake(['https://sms.test/*'=>Http::response(['status'=>'ok'],200)]);
  $result=(new MarketerInvitationService())->issue($actor);
  $this->assertTrue($result['sent']);$this->assertSame('sent',$result['invitation']->fresh()->delivery_status);
  Http::assertSent(fn($request)=>$request->url()==='https://sms.test/send' && $request['recipients']===['+233241234567'] && str_contains($request['message'],'/marketer-activate/'));
 }
 public function test_portal_labels_have_explicit_english_and_french_catalogues(): void {
  $this->assertSame('Forgot password?',__('portal.forgot_password',[],'en'));$this->assertSame('Mot de passe oublié ?',__('portal.forgot_password',[],'fr'));
 }
 public function test_workspace_views_render_shared_navigation_and_owner_records(): void {
  view()->share('errors',new \Illuminate\Support\ViewErrorBag());
  $actor=$this->actor();Auth::guard('admin')->setUser($actor);
  $id=DB::table('stores')->insertGetId(['name'=>'Ejura Maize Cooperative','marketer_id'=>$actor->id]);
  (new RegionalVisitRequestService())->create($actor,$this->data());
  $portal=$this->portal();
  $views=[
   'farmers'=>$portal->farmers(Request::create('/marketer/farmers')),
   'farmer'=>$portal->farmer($id),
   'account'=>$portal->account(),
   'visits'=>(new RegionalVisitRequestController())->index(Request::create('/marketer/visit-requests')),
   'overview'=>view('marketer.dashboard',['marketer'=>$actor,'summary'=>['stores'=>1,'field_verified_stores'=>0,'eligible'=>125,'currency'=>'GHS'],'stores'=>\App\Models\Store::withoutGlobalScopes()->whereKey($id)->get(),'pendingBackyardCount'=>0,'upcomingToursCount'=>0]),
  ];
  foreach($views as $name=>$view) {
   $path=['farmers'=>'/marketer/farmers','farmer'=>'/marketer/farmers/1','account'=>'/marketer/account','visits'=>'/marketer/visit-requests?new=1','overview'=>'/marketer'][$name];
   $request=Request::create($path);$route=app('router')->getRoutes()->match($request);$request->setRouteResolver(fn()=>$route);app()->instance('request',$request);
   $html=$view->render();$this->assertStringContainsString('Marketer sidebar',$html);$this->assertStringContainsString('id="workspace-menu"',$html);$this->assertStringContainsString('id="new-dynamic-submit-model"',$html);$this->assertStringNotContainsString('mobile-bottom-nav',$html);
   $this->assertStringContainsString('Farmers',$html);$this->assertStringContainsString('Visits',$html);$this->assertStringContainsString('Account',$html);
   if ($name==='overview') {
    $this->assertStringNotContainsString('Work needing attention',$html);
    $this->assertStringNotContainsString('Upcoming tours',$html);
    $this->assertStringContainsString('Upcoming visits',$html);
   }
   if ($directory=getenv('ADUANEFIE_SCREENSHOT_DIR')) { if(!is_dir($directory))mkdir($directory,0700,true);file_put_contents($directory.'/'.$name.'.html',str_replace(['https://localhost','http://localhost'],['http://127.0.0.1:3012','http://127.0.0.1:3012'],$html)); }
  }
 }
 public function test_overview_attention_uses_owned_records_and_only_latest_follow_up(): void {
  $a=$this->actor();$b=$this->actor(5,'Volta');
  $due=DB::table('stores')->insertGetId(['name'=>'Due farm','marketer_id'=>$a->id]);
  $later=DB::table('stores')->insertGetId(['name'=>'Later farm','marketer_id'=>$a->id]);
  $other=DB::table('stores')->insertGetId(['name'=>'Other farm','marketer_id'=>$b->id]);
  foreach([$due,$later,$other] as $id) DB::table('farmer_field_checks')->insert(['store_id'=>$id,'marketer_id'=>$id===$other?$b->id:$a->id,'follow_up_on'=>today()->subDay()]);
  DB::table('farmer_field_checks')->insert(['store_id'=>$later,'marketer_id'=>$a->id,'follow_up_on'=>today()->addDay()]);
  $service=new RegionalVisitRequestService();$r=$service->create($a,$this->data());
  $admin=$this->actor(1);
  $service->transition($admin,$r->id,['status'=>'needs_information','decision_note'=>'Confirm access']);
  $service->create($b,$this->data());
  $ownTour=RegionalTour::create(['title'=>'Own upcoming','region'=>'Ashanti','status'=>'open','start_date'=>today()->addDay()]);
  RegionalTour::create(['title'=>'Other upcoming','region'=>'Volta','status'=>'open','start_date'=>today()->addDay()]);
  RegionalTour::create(['title'=>'Expired','region'=>'Ashanti','status'=>'open','start_date'=>today()->subDay()]);
  $scheduled=$service->create($a,array_replace($this->data(),['request_key'=>(string)Str::uuid(),'district'=>'Scheduled visit']));
  $service->transition($admin,$scheduled->id,['status'=>'under_review']);
  $service->transition($admin,$scheduled->id,['status'=>'approved']);
  $service->transition($admin,$scheduled->id,['status'=>'scheduled','tour_id'=>$ownTour->id]);
  $workspace=(new \App\Services\MarketerWorkspaceService())->overview($a);
  $this->assertSame(1,$workspace['followUpCount']);$this->assertSame($due,$workspace['followUps']->first()->store_id);
  $this->assertSame(1,$workspace['needsReplyCount']);$this->assertSame([$r->id],$workspace['visitRequests']->pluck('id')->all());
  $this->assertSame(1,$workspace['upcomingToursCount']);$this->assertSame('Own upcoming',$workspace['nextTours']->first()->title);
  Auth::guard('admin')->setUser($a);
  $filtered=$this->portal()->farmers(Request::create('/marketer/farmers?follow_up=due'))->getData()['farms'];
  $this->assertSame([$due],$filtered->pluck('id')->all());
 }
 public function test_preloaded_regions_and_admin_save_preserve_existing_credentials_and_roles(): void {
  $this->assertCount(16,\App\Support\MarketerRegions::options());
  $this->assertSame('Bono East',\App\Support\MarketerRegions::normalize('  bono   east REGION '));
  $this->assertSame(['Ashanti','Ashanti Region'],\App\Support\MarketerRegions::variants('Ashanti Region'));
  $super=$this->actor(1);$marketer=$this->actor();$hash=$marketer->password;
  Auth::guard('admin')->setUser($super);
  \Brian2694\Toastr\Facades\Toastr::shouldReceive('success')->once();
  $controller=new \App\Http\Controllers\Admin\MarketerController(new MarketerCommissionService());
  $data=['f_name'=>'Updated name','email'=>$marketer->email,'phone'=>'0000000000','marketer_region'=>'ashanti region','send_notification'=>false];
  $controller->storeMarketer(Request::create('/','POST',$data));
  $this->assertSame($hash,$marketer->fresh()->password);$this->assertSame('Ashanti',$marketer->fresh()->marketer_region);
  try{$controller->storeMarketer(Request::create('/','POST',array_replace($data,['email'=>$super->email])));$this->fail('Staff role overwritten');}
  catch(ValidationException $e){$this->assertArrayHasKey('email',$e->errors());$this->assertSame(1,(int)$super->fresh()->role_id);}
  try{$controller->storeMarketer(Request::create('/','POST',array_replace($data,['marketer_region'=>'Unknown region'])));$this->fail('Unknown territory accepted');}
  catch(ValidationException $e){$this->assertArrayHasKey('marketer_region',$e->errors());}
 }
 public function test_direct_admin_marketer_creation_issues_a_setup_link_instead_of_setting_a_known_password(): void {
  Auth::guard('admin')->setUser($this->actor(1));
  $delivery=\Mockery::mock(MarketerInvitationService::class);
  $delivery->shouldReceive('issue')->once()->with(\Mockery::on(fn($actor)=>$actor->isMarketer() && $actor->marketer_region==='Volta'))->andReturn(['sent'=>true]);
  $this->app->instance(MarketerInvitationService::class,$delivery);
  \Brian2694\Toastr\Facades\Toastr::shouldReceive('success')->once();
  $controller=new \App\Http\Controllers\Admin\MarketerController(new MarketerCommissionService());
  $controller->storeMarketer(Request::create('/','POST',['f_name'=>'New partner','email'=>'new@example.test','phone'=>'0000000000','marketer_region'=>'Volta','password'=>'ignored-client-password','send_notification'=>true]));
  $actor=Admin::where('email','new@example.test')->firstOrFail();
  $this->assertFalse(Hash::check('Aduanefie@2026',$actor->password));$this->assertFalse(Hash::check('ignored-client-password',$actor->password));
 }
 public function test_activation_still_requires_mfa_before_an_authenticated_session_exists(): void {
  $actor=$this->actor();$token=Str::random(64);
  MarketerInvitation::create(['marketer_id'=>$actor->id,'token_hash'=>hash('sha256',$token),'expires_at'=>now()->addHour()]);
  $request=Request::create('/marketer-activate/'.$token,'POST',['password'=>'fixture-new-password','password_confirmation'=>'fixture-new-password']);
  $request->setLaravelSession(app('session.store'));
  $mfa=app(\App\Services\AdminMfaService::class);
  $response=(new \App\Http\Controllers\MarketerInvitationController())->activate($request,$token,new MarketerInvitationService(),$mfa);
  $this->assertStringContainsString('/marketer-mfa/setup',$response->getTargetUrl());
  $this->assertFalse(Auth::guard('admin')->check());
  $this->assertSame($actor->id,$mfa->pending($request)['id']);
  $this->assertFalse($mfa->isVerifiedFor($actor));
 }
 public function test_security_code_refresh_replaces_only_the_session_challenge(): void {
  $request=Request::create('/auth/captcha');$request->setLaravelSession(app('session.store'));
  $request->session()->put('six_captcha','old-fixture');
  $response=(new \App\Http\Controllers\AuthCaptchaController())->refresh($request);
  $this->assertSame(200,$response->getStatusCode());$this->assertStringStartsWith('data:image/',$response->getData(true)['image']);
  $this->assertNotSame('old-fixture',$request->session()->get('six_captcha'));
  $this->assertStringContainsString('no-store',$response->headers->get('Cache-Control'));
  $this->assertArrayNotHasKey('phrase',$response->getData(true));
 }
 public function test_admin_password_reset_form_renders_without_a_dead_captcha_route(): void {
  view()->share('errors',new \Illuminate\Support\ViewErrorBag());
  $html=view('auth.reset-password',['token'=>'fixture-only','site_direction'=>'ltr','locale'=>'en'])->render();
  $this->assertStringContainsString('reset-password-submit',$html);
  $this->assertStringNotContainsString('reload-captcha',$html);
  $this->assertStringContainsString('aduanefie-design-system.css',$html);
 }
 public function test_non_admin_review_is_rejected_before_validating_any_request_data(): void {
  Auth::guard('admin')->setUser($this->actor());
  try {(new RegionalVisitRequestController())->adminUpdate(Request::create('/','POST',[]),999,new RegionalVisitRequestService());$this->fail('Non-admin reached validation');}
  catch(HttpException $e){$this->assertSame(403,$e->getStatusCode());}
 }
}
