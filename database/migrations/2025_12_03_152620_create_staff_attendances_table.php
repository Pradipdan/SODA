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
        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile_number', 20);
            $table->time('in_time');
            $table->time('out_time');
            $table->string('duration')->nullable();
            $table->string('staff_name');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->enum('payment_mode', ['cash', 'online']);
            $table->decimal('amount', 10, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_attendances');
    }
};
