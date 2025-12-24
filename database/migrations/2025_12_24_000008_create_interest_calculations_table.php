<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interest_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('party_id')->constrained('parties')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('interest_type')->default('simple');
            $table->decimal('principal', 15, 2);
            $table->decimal('rate', 5, 2); // Interest rate percentage
            $table->integer('days');
            $table->decimal('interest_amount', 15, 2);
            $table->json('day_wise_breakdown')->nullable(); // Store day-wise calculation
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            $table->index('party_id');
            $table->index('start_date');
            $table->index('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interest_calculations');
    }
};
