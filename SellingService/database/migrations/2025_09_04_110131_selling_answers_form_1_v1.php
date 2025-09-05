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
        Schema::create("selling_answers_form_1", function(Blueprint $table){
            $table->id();
            $table->string("owner_fname");
            $table->string("owner_lname");
            $table->string("owner_phone");
            $table->string("land_type");
            $table->string("region");
            $table->string("province");
            $table->string("city");
            $table->string("street");
            $table->string("alley");
            $table->string("number"); //pelak khane
            $table->string("unit"); //shomare vahed
            //because of having different forms, with differetn cols of rahn, we made them nullable
            $table->string("rahn")->nullable();
            $table->string("ejare")->nullable();
            $table->string("rahn_kamel")->nullable();
            $table->string("type")->default("selling");

            //make primary key
            $table->string("tr_code")->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("selling_answers_form_1");
    }
};
