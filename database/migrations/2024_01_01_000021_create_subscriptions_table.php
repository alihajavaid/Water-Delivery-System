<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->string('subscription_name');
            $table->text('description')->nullable();
            $table->integer('frequency_days')->default(7);
            $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
            $table->date('started_at');
            $table->date('paused_at')->nullable();
            $table->date('cancelled_at')->nullable();
            $table->date('next_delivery_date');
            $table->json('items')->nullable();
            $table->decimal('monthly_cost', 10, 2);
            $table->integer('delivery_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'customer_id']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
