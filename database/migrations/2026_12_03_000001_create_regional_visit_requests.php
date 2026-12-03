<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('farmer_field_checks', function (Blueprint $table) {
   $table->id(); $table->unsignedBigInteger('store_id')->index(); $table->unsignedBigInteger('marketer_id')->index();
   $table->string('cultivation_status',40)->nullable(); $table->date('next_harvest_date')->nullable(); $table->text('notes')->nullable(); $table->date('follow_up_on')->nullable(); $table->timestamps();
  });
  Schema::create('marketer_invitations', function (Blueprint $table) {
   $table->id(); $table->unsignedBigInteger('marketer_id')->index(); $table->string('token_hash',64)->unique();
   $table->timestamp('expires_at'); $table->timestamp('used_at')->nullable(); $table->string('delivery_status',20)->default('pending'); $table->timestamps();
  });
  Schema::create('regional_visit_requests', function (Blueprint $table) {
   $table->id(); $table->unsignedBigInteger('marketer_id')->index();
   $table->uuid('request_key')->unique(); $table->string('region',100); $table->string('district',120);
   $table->string('purpose',40); $table->unsignedInteger('farmer_count');
   $table->string('crops',255)->nullable(); $table->date('preferred_from'); $table->date('preferred_to');
   $table->string('meeting_point',255); $table->text('notes')->nullable();
   $table->string('status',30)->default('submitted')->index();
   $table->unsignedBigInteger('tour_id')->nullable()->index(); $table->unsignedBigInteger('reviewed_by')->nullable();
   $table->text('decision_note')->nullable(); $table->timestamp('reviewed_at')->nullable(); $table->timestamps();
   $table->index(['marketer_id','status']);
  });
  Schema::create('regional_visit_request_events', function (Blueprint $table) {
   $table->id(); $table->unsignedBigInteger('visit_request_id')->index(); $table->unsignedBigInteger('actor_id');
   $table->string('from_status',30)->nullable(); $table->string('to_status',30); $table->text('note')->nullable(); $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('farmer_field_checks'); Schema::dropIfExists('marketer_invitations'); Schema::dropIfExists('regional_visit_request_events'); Schema::dropIfExists('regional_visit_requests'); }
};
