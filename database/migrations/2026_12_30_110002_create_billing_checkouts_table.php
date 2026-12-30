<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('billing_checkouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('stripe_session_id')->unique();
            $table->string('plan_slug', 40);
            $table->string('plan_name', 100);
            $table->unsignedInteger('amount_cents');
            $table->string('currency', 8)->default('usd');
            $table->string('customer_email')->nullable();
            $table->string('status', 24)->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_checkouts');
    }
};
