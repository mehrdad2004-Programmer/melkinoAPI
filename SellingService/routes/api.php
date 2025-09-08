<?php

use App\Http\Controllers\v1\ProvinceDetailsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\v1\SellingAnswersController;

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
        Route::patch("/updateRegions", [ProvinceDetailsController::class, "updateRegionDetails"]);
        Route::delete("/deleteProvinces", [ProvinceDetailsController::class, "deleteProvinces"]);
        Route::delete("/-", [ProvinceDetailsController::class, "deleteCities"]);
    });

    Route::prefix("answers")->group(function(){
        Route::get("getSellingData", [SellingAnswersController::class, "getSellingAnswers"]);
        Route::post("insertSellingData", [SellingAnswersController::class, "insertSellingAnswers"]);
        Route::patch("updateSellingData", [SellingAnswersController::class, "updateSellingAnswer"]);
        Route::delete("deleteSellingData", [SellingAnswersController::class, "deleteSellingAnswer"]);

        Route::post("insertWorkflowData", [SellingAnswersController::class, "workflowInsertSellingAnswer"]);
        Route::delete("deleteWorkflowData", [SellingAnswersController::class, "workflowDeleteSellingAnswer"]);
        Route::post("insertEventData", [SellingAnswersController::class, "eventInsertSellingAnswer"]);
        Route::delete("deleteEventData", [SellingAnswersController::class, "eventDeleteSellingAnswer"]);

        Route::post("sellingDocs", [SellingAnswersController::class, "sellingDocsUpload"]);
        Route::post("sellingPics", [SellingAnswersController::class, "sellingPicsUpload"]);
    });
});


Route::get("test", [SellingAnswersController::class, "test"]);
