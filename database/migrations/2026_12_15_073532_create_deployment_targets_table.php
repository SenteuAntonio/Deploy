<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deployment_targets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('host', 255);
            $table->unsignedSmallInteger('port')->default(22);
            $table->string('username', 100);
            $table->longText('private_key');
            $table->text('passphrase')->nullable();
            $table->string('host_fingerprint', 64);
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('last_checked_at')->nullable();
            $table->text('last_check_error')->nullable();
            $table->foreignId('created_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['host', 'port']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deployment_targets');
    }
};
