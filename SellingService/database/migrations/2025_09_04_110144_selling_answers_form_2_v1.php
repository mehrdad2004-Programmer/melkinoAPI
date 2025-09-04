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
        Schema::create("selling_answers_form_2", function(Blueprint $table){
            $table->id();
            $table->string("meter")->nullable(); //it is null because mulit fomrs are inserting, with differetn meter cols
            $table->string("bedroom_no");
            $table->string("building_age");
            $table->string("license_status");
            $table->string("land_property");
            $table->string("floors");
            $table->string("unit_per_floor");
            $table->string("land_direction");
            $table->string("cash_budget");
            $table->string("rebuild")->default("no"); // allowed : yes/no;
            $table->string("cooling"); //this is an structured string, seperated by , per each property
            $table->string("heating"); // this is an structured string, separated by , per each property
            $table->string("floor_type"); //jense kaf
            $table->string("wc");
            $table->string("total_price");
            $table->string("meter_price");
            $table->string("floor_meter")->nullable();
            $table->string("balconey_meter")->nullable();//it is null because mulit fomrs are inserting, with differetn meter cols;
            $table->string("dahane_meter")->nullable();//it is null because mulit fomrs are inserting, with differetn meter cols;
            $table->string("ground_meter")->nullable();//it is null because mulit fomrs are inserting, with differetn meter cols;
            $table->string("building_ground_meter")->nullable();//it is null because mulit fomrs are inserting, with differetn meter cols
            $table->string("meter_on_ground")->nullable();//it is null because mulit fomrs are inserting, with differetn meter cols
            $table->string("land_usage");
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
        Schema::dropIfExists("selling_answers_form_2");
    }
};
