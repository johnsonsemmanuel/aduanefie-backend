<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('marketer_phone_verifications')
            && ! Schema::hasColumn('marketer_phone_verifications', 'consumed_at')) {
            Schema::table('marketer_phone_verifications', function (Blueprint $table) {
                $table->timestamp('consumed_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('marketer_phone_verifications')
            && Schema::hasColumn('marketer_phone_verifications', 'consumed_at')) {
            Schema::table('marketer_phone_verifications', function (Blueprint $table) {
                $table->dropColumn('consumed_at');
            });
        }
    }
};
