<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('member_id');
            $table->string('member_name');

            $table->unsignedBigInteger('field_id');
            $table->string('field_name');
            $table->string('field_type');

            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->integer('duration');
            $table->integer('price_per_hour');
            $table->integer('total_price');

            $table->enum('status', ['booked', 'cancelled', 'finished'])->default('booked');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
