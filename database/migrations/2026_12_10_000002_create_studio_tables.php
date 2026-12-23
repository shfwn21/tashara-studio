<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crews', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role', 20); // fotografer | videografer
            $table->string('specialty')->nullable();
            $table->text('bio')->nullable();
            $table->string('instagram')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 20); // foto | video | foto_video
            $table->text('description')->nullable();
            $table->text('features')->nullable(); // satu fitur per baris
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('duration_hours')->default(2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('portofolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 50);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->restrictOnDelete();
            $table->foreignId('photographer_id')->nullable()->constrained('crews')->nullOnDelete();
            $table->foreignId('videographer_id')->nullable()->constrained('crews')->nullOnDelete();
            $table->date('event_date');
            $table->string('start_time', 5);
            $table->string('location');
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_price');
            $table->unsignedInteger('dp_amount');
            $table->string('status', 30)->default('menunggu_dp');
            $table->dateTime('dp_due_at');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20); // dp | pelunasan
            $table->unsignedInteger('amount');
            $table->string('method', 50);
            $table->string('sender_name');
            $table->string('proof_path');
            $table->string('status', 30)->default('menunggu_verifikasi');
            $table->text('admin_note')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('portofolios');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('crews');
    }
};
