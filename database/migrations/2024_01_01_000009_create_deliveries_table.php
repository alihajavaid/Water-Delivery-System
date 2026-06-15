<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
            $table->foreignId('route_id')->nullable()->constrained('routes')->onDelete('set null');
            $table->string('delivery_number')->unique();
            $table->enum('status', ['pending', 'assigned', 'in_transit', 'arrived', 'completed', 'failed', 'rescheduled'])->default('pending');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('departed_at')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('latitude_picked', 10, 8)->nullable();
            $table->decimal('longitude_picked', 11, 8)->nullable();
            $table->decimal('latitude_delivered', 10, 8)->nullable();
            $table->decimal('longitude_delivered', 11, 8)->nullable();
            $table->string('signature_image')->nullable();
            $table->string('proof_image')->nullable();
            $table->text('notes')->nullable();
            $table->integer('bottles_delivered')->default(0);
            $table->integer('bottles_returned')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'delivery_number']);
            $table->index(['tenant_id', 'driver_id']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
