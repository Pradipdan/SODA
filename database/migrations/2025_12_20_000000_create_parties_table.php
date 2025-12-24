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
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('party_code')->nullable()->unique();
            $table->string('party_name');
            $table->string('city')->nullable();
            $table->string('phone_number')->nullable();
            $table->text('remarks')->nullable();
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('vatav', 15, 2)->default(0);
            $table->string('partner_party_code')->nullable();
            $table->decimal('partner_code_per', 5, 2)->default(0);
            $table->string('partner_b_party_code')->nullable();
            $table->decimal('partner_b_code_per', 5, 2)->default(0);
            $table->string('third_party_code')->nullable();
            $table->decimal('party_session_comm', 5, 2)->default(0);
            $table->decimal('th_party_session_comm', 5, 2)->default(0);
            $table->decimal('party_oneday_comm', 5, 2)->default(0);
            $table->decimal('th_party_oneday_comm', 5, 2)->default(0);
            $table->decimal('party_test_comm', 5, 2)->default(0);
            $table->decimal('th_party_test_comm', 5, 2)->default(0);
            $table->boolean('is_view_in_general')->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parties');
    }
};
