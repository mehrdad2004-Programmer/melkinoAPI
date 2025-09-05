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
        Schema::create("selling_docs", function(Blueprint $table){
            $table->id();
            $table->string("id_no");
            $table->string("place_exp");
            $table->string("tr_code");

            $table->foreign("tr_code")
                ->references("tr_code")
                ->on("selling_answers_form_1")
                ->onUpdate("cascade")
                ->onDelete("no action");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("selling_docs");
    }
};
