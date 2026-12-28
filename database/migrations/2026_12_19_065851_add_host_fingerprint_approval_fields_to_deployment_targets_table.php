<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deployment_targets', function (Blueprint $table) {
            $table->string('discovered_host_fingerprint', 64)->nullable();
            $table->timestamp('host_fingerprint_confirmed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('deployment_targets', function (Blueprint $table) {
            $table->dropColumn([
                'discovered_host_fingerprint',
                'host_fingerprint_confirmed_at',
            ]);
        });
    }
};
