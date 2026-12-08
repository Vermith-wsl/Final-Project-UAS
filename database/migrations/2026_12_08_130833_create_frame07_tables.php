<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('city', 80);
            $table->string('name', 120);
            $table->timestamps();
        });

        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('theme_name', 120);
            $table->string('vibe_desc', 255);
            $table->unsignedInteger('base_price');
            $table->unsignedInteger('capacity')->default(4);
            $table->unsignedInteger('duration_minutes')->default(20);
            $table->timestamps();
        });

        Schema::create('addons', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 50);
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('studio_id')->constrained('studios')->cascadeOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 30);
            $table->string('package_label', 120);
            $table->unsignedInteger('package_price');
            $table->date('session_date');
            $table->string('session_slot', 30);
            $table->unsignedInteger('total_price');
            $table->boolean('is_ldr_gift')->default(false);
            $table->string('recipient_name', 120)->nullable();
            $table->text('surprise_message')->nullable();
            $table->string('payment_proof', 255)->nullable();
            $table->string('photo_gallery_url', 500)->nullable();
            $table->string('status', 40)->default('pending_payment');
            $table->timestamps();
        });

        Schema::create('booking_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('addon_id')->constrained('addons')->cascadeOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedInteger('unit_price');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_addons');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('addons');
        Schema::dropIfExists('studios');
        Schema::dropIfExists('branches');
    }
};