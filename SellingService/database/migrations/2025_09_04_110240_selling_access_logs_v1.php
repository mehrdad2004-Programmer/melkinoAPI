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
        Schema::create("selling_access_logs", function(Blueprint $table){
            $table->id();
            $table->string("tr_code");

            //make tr_code as foreign key related to tr_code in selling_answers_form_1
            $table->foreign("tr_code")
                ->references("tr_code")
                ->on("selling_answers_form_1")
                ->onDelete("no action")
                ->onUpdate("no action");

            $table->string("form_no");
            $table->string("username");
            $table->string("ip_address");
            $table->string("user_agent");
            $table->string("date");
            $table->string('time');
            $table->timestamps();
       });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("selling_access_logs");
    }
};
