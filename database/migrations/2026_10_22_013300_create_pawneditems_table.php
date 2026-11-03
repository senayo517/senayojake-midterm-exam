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
        Schema::create('pawneditems', function (Blueprint $table) {
            $table->id('item_id');
            $table->foreignld('customer_id')
            ->constrained('customer', customer_id)
            ->oneDELETE('cascade');
            $table->foreignld('category_id')
            ->constrained('item_categories,' 'category_id')
            ->oneDELETE('restrict');
            $table->text('item_description');
            $
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawneditems');
    }
};
