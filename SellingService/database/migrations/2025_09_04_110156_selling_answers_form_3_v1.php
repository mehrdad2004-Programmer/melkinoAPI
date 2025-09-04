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
        Schema::create("selling_answers_form_3", function(Blueprint $table){
            $table->id();
            $table->string("reason");
            $table->string("fast_price");
            $table->string("visiting_time"); //must be only one string, for example 23:00 - 00:00
            $table->string("deadline"); // must be a date passed as string
            $table->string("how_long"); // for example 1 month, 2 months, 3 ...
            $table->string("customers_number"); // number of customers who visited
            $table->string("why_not");
            $table->string("favorite_neighbor")->nullable();
            $table->string("tr_code");

            //make tr_code as foreign key related to tr_code in selling_answers_form_1
            $table->foreign("tr_code")
                ->references("tr_code")
                ->on("selling_answers_form_1")
                ->onDelete("no action")
                ->onUpdate("no action");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("selling_sell_answers_form_3");
    }
};
