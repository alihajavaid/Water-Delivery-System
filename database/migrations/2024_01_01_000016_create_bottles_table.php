<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bottles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('bottle_code')->unique();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->enum('status', ['with_customer', 'with_driver', 'returned', 'lost', 'damaged'])->default('with_customer');
            $table->enum('condition', ['good', 'damaged', 'lost'])->default('good');
            $table->date('issue_date');
            $table->date('return_date')->nullable();
            $table->decimal('deposit_amount', 10, 2)->default(0);
            $table->boolean('deposit_returned')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'bottle_code']);
            $table->index(['tenant_id', 'customer_id']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bottles');
    }
};
