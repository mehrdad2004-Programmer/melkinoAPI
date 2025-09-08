<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\v1\SellingServiceController;
use App\Models\v1\CoreESBRoutesModel;

$routeData = CoreESBRoutesModel::where("status", "active")->get();

// dd($routeData);

foreach($routeData as $item)
    {
        Route::prefix($item['service'])->group(function() use ($item){
            Route::prefix($item['version'])->group(function() use ($item){
                Route::prefix($item['prefix'])->group(function() use ($item){
                    Route::{$item['method']}($item['route'], [SellingServiceController::class, "makeRequest"]);
                });
            });
        });
    }


Route::get("test", function(){
    dd("hello");
});