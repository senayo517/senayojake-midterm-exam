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
        Schema::create('pawn_loans', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->pawned_item_id();
            $table->loan_amount();
            $table->monthly_interest_rate();
            $table->
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawn_loans');
    }
};
