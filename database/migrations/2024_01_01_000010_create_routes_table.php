<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
            $table->string('route_name');
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active');
            $table->integer('stops_count')->default(0);
            $table->decimal('estimated_distance_km', 10, 2)->nullable();
            $table->integer('estimated_duration_minutes')->nullable();
            $table->date('assigned_date')->nullable();
            $table->json('waypoints')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'route_name']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
