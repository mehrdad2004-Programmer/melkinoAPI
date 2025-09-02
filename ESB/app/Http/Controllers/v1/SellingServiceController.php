<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\v1\CoreESBRoutesModel;
use Illuminate\Support\Facades\URL;
use Termwind\Components\BreakLine;

class SellingServiceController extends Controller
{
    public function makeRequest()
        {
            $BASE_URL = env("APP_URL");
            $URL_exp = explode("/", parse_url($_SERVER['REQUEST_URI'])['path']);

            $URI = $BASE_URL . "melkinuAPI/" . $URL_exp[2] . "/" . "api/" . $URL_exp[3] . "/" . $URL_exp[4] . "/" . $URL_exp[5];

            switch($_SERVER['REQUEST_METHOD'])
                {
                    case "GET" :
                        $response = Http::get($URI[0]);
                        return $response->json();
                    case "POST":
                        $response = Http::post($URI[0]);
                        return $response->json();
                    case "PATCH":
                        $response = Http::patch($URI[0]);
                        return $response->json();
                    case "DELETE":
                        $response = Http::delete($URI[0]);
                        return $response->json();
                }
        }
}
