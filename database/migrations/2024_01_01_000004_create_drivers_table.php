<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('avatar')->nullable();
            $table->string('license_number')->unique();
            $table->date('license_expiry');
            $table->string('license_image')->nullable();
            $table->string('national_id')->unique();
            $table->string('national_id_image')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended', 'on_leave'])->default('active');
            $table->decimal('daily_rate', 10, 2)->nullable();
            $table->decimal('balance', 10, 2)->default(0);
            $table->integer('deliveries_count')->default(0);
            $table->decimal('rating', 3, 2)->default(5);
            $table->string('vehicle_id')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'email']);
            $table->unique(['tenant_id', 'phone']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
