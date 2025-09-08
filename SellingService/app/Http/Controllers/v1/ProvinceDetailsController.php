<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\v1\CoreProvinceDetailsModel;
use App\Services\v1\ProvinceDetailsService;

class ProvinceDetailsController extends Controller
{
    public $province;

    public function __construct()
        {
            $this->province = new ProvinceDetailsService();
        }

    public function getProvinceDetails()
        {
            try
                {
                    $data = $this->province->getProvinces();

                    return response()->json($data, $data[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "msg" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }

        }

    public function updateRegionDetails(Request $request)
        {
            try
                {
                    //update only sigle city regions
                    $data = $this->province->updateRegions(
                        id:$request->id,
                        newRegions:$request->newRegions
                    );

                    return response()->json($data, $data[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function deleteCities(Request $request)
        {
            try
                {
                    //cities must be an array of cities name
                    foreach($request->cities as $item){
                        $data = $this->province->deleteCities($item);

                        if($data[0]['statuscode'] != 200)
                            {
                                return response()->json([
                                    "msg" => "not deleted",
                                    "statuscode" => 400
                                ], 400);
                            }
                    }

                    return response()->json([
                        "msg" => "deleted",
                        "statuscode" => 200
                    ], 200);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function deleteProvinces(Request $request)
        {
            try
                {
                    //provinces must be an array of provinces name
                    foreach($request->provinces as $item){
                        $data = $this->province->deleteProvinces($item);

                        if($data[0]['statuscode'] != 200)
                            {
                                return response()->json([
                                    "msg" => "not deleted",
                                    "statuscode" => 400
                                ], 400);
                            }
                    }

                    return response()->json([
                        "msg" => "deleted",
                        "statuscode" => 200
                    ], 200);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function newProvinceDetails(Request $request)
        {
            try
                {
                    //to pass new recored, each by an object contained by an array in records key
                    foreach($request->records as $item)
                        {
                            $data = $this->province->insertNewRecord($item);
                            if($data[0]["statuscode"] != 201)
                                {
                                    return response()->json([
                                        "msg" => "not inserted",
                                        "statuscode" => 400
                                    ], 400);
                                }
                        }

                    return response()->json([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ], 201);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }
}
