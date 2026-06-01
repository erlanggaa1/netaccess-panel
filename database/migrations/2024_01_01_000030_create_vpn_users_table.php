<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vpn_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('restrict');
            $table->string('username')->unique();
            $table->text('public_key')->nullable();
            $table->text('private_key')->nullable();
            $table->text('preshared_key')->nullable();
            $table->string('assigned_ip')->nullable();
            $table->string('dns')->default('1.1.1.1, 8.8.8.8');
            $table->string('endpoint')->nullable();
            $table->string('allowed_ips')->default('0.0.0.0/0');
            $table->enum('status', ['active', 'suspended', 'expired'])->default('active');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->bigInteger('upload_usage')->default(0);
            $table->bigInteger('download_usage')->default(0);
            $table->string('config_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vpn_users');
    }
};
