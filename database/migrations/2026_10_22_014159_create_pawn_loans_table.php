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
            $table->foreignId('pawned_item_id')->nullable()->constrained('pawneditems', 'item_id')->nullOnDelete();
            $table->string('customer_id_no', 50);
            $table->string('customer_name', 100);
            $table->string('item_category', 50);
            $table->text('item_description');
            $table->decimal('appraised_value', 10, 2);
            $table->decimal('loan_amount', 10, 2);
            $table->decimal('monthly_interest_rate', 5, 2);
            $table->date('loan_date');
            $table->date('maturity_date');
            $table->decimal('interest_due', 10, 2);
            $table->string('loan_status', 30);
            $table->timestamps();

            $table->index(['loan_status', 'maturity_date']);
            $table->index('customer_id_no');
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
