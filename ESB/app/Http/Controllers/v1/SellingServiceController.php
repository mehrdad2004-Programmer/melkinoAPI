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
    public function makeRequest(Request $request)
    {
        $BASE_URL = env("APP_URL") . "/";
        $URL_exp = explode("/", parse_url($_SERVER['REQUEST_URI'])['path']);
        $URI = $BASE_URL . $URL_exp[1] . "/" . $URL_exp[4] . "/api/" . $URL_exp[5] . "/" . $URL_exp[6] . "/" . $URL_exp[7];
        
        switch($_SERVER['REQUEST_METHOD'])
        {
            case "GET":
                $response = Http::withHeaders([
                    "Content-Type" => "application/json"
                ])->get($URI);
                return $response->json();
                
            case "POST":
                // Handle file uploads properly
                if ($request->hasFile('pics')) {
                    $http = Http::asMultipart();
                    
                    // Add all non-file form data
                    foreach ($request->except('pics') as $key => $value) {
                        $http = $http->attach($key, $value);
                    }
                    
                    // Add files - handle array structure correctly
                    foreach ($request->file('pics') as $index => $file) {
                        $http = $http->attach(
                            "pics[$index]", // This creates the array structure
                            fopen($file->getRealPath(), 'r'),
                            $file->getClientOriginalName()
                        );
                    }
                    
                    $response = $http->post($URI);
                } else {
                    // Regular POST without files
                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                    ])->post($URI, $request->all());
                }
                return $response->json();
    
            case "PATCH":
                $response = Http::patch($URI, $request->all());
                return $response->json();
                
            case "DELETE":
                $response = Http::delete($URI);
                return $response->json();
        }
    }
}
