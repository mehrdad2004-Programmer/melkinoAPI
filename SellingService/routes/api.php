<?php

use App\Http\Controllers\v1\ProvinceDetailsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//controllers
use App\Http\Controllers\v1\SellingQuestionsController;

//question routes
Route::prefix("v1")->group(function(){
    Route::prefix("questions")->group(function(){
        Route::get("/getQuestions", [SellingQuestionsController::class, "getSellingQuestions"]);
        Route::post("/newQuestions", [SellingQuestionsController::class, "insertSellingQuestions"]);
        Route::patch("/updateQuestions", [SellingQuestionsController::class, "updateSellingQuestions"]);
        Route::delete("/deleteQuestions", [SellingQuestionsController::class, "deleteSellingQuestions"]);
    });

    Route::prefix("provinces")->group(function(){
        Route::get("/getProvinces", [ProvinceDetailsController::class, "getProvinceDetails"]);
        Route::post("/newProvinces", [ProvinceDetailsController::class, "newProvinceDetails"]);
        Route::patch("/updateProvince", [ProvinceDetailsController::class, "updateRegionDetails"]);
        Route::delete("/deleteProvinces", [ProvinceDetailsController::class, "deleteProvinces"]);
        Route::delete("/deleteCities", [ProvinceDetailsController::class, "deleteCities"]);
    });
});
