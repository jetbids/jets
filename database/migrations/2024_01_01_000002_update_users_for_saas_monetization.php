<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'broker', 'viewer'])->default('broker')->after('email');
            $table->enum('subscription_tier', ['free', 'basic', 'pro', 'enterprise'])->default('free')->after('role');
            $table->integer('report_credits')->default(0)->after('subscription_tier');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'subscription_tier', 'report_credits']);
        });
    }
};