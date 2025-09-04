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
        Schema::create("selling_work_flow", function(Blueprint $table){
            //storing refering info
            $table->id();
            $table->string("sender");
            $table->string("receptor");
            $table->string("date"); //date of refer
            $table->string("time"); //time of refer
            $table->string("tr_code");

            //make tr_code as foreign key related to tr_code in selling_answers_form_1
            $table->foreign("tr_code")
                ->references("tr_code")
                ->on("selling_answers_form_1")
                ->onDelete("no action")
                ->onUpdate("no action");

            $table->string("description")->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("selling_work_flow");
    }
};
