<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deployment_targets', function (Blueprint $table) {
            $table->string('host_fingerprint', 64)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('deployment_targets', function (Blueprint $table) {
            $table->string('host_fingerprint', 64)->nullable(false)->change();
        });
    }
};
