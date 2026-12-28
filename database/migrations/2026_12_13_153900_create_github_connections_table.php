<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('github_connections', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('installation_id')->unique();
            $table->string('account_login', 255);
            $table->string('account_type', 30)->nullable();
            $table->string('account_node_id', 255)->nullable();

            $table->json('permissions')->nullable();
            $table->string('repository_selection', 30)->nullable();
            $table->string('status', 30)->default('active')->index();

            $table->foreignId('connected_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('installed_at')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();

            $table->index(['account_login', 'account_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('github_connections');
    }
};
