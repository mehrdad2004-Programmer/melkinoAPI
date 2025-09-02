<?php
    namespace App\Services\v1;

    use App\Models\v1\CoreProvinceDetailsModel;
use Exception;

    class ProvinceDetailsService
        {
            public function getProvinces()
                {
                    try
                        {
                            $data = CoreProvinceDetailsModel::orderBy("province")
                                ->get()
                            ->groupBy("province");


                            if($data->isEmpty())
                                {
                                    return response()->json([
                                        "msg" => "not found",
                                        "statuscode" => 404
                                    ], 404);
                                }

                            return array([
                                "data" => $data,
                                "statuscode" => 200
                            ]);
                        }
                    catch(\Exception $e)
                        {
                            return array([
                                "err" => $e->getMessage() . " at line " . $e->getLine(),
                                "statuscode" => 500
                            ]);
                        }
                }

            public function updateRegions(int $id, string $newRegions)
                {
                    try
                        {
                            $data = CoreProvinceDetailsModel::findOrFail($id);

                            $data->update([
                                "region" => $newRegions
                            ]);

                            return array([
                                "msg" => "updated",
                                "statuscode" =>200
                            ]);
                        }
                    catch(\Exception $e)
                        {
                            return array([
                                "err" => $e->getMessage() . " at line " . $e->getLine(),
                                "statuscode" => 500
                            ]);
                        }
                }

            public function deleteCities(string $city)
                {
                    try
                        {
                            $city = CoreProvinceDetailsModel::where("city", $city);

                            if(!$city->first())
                                {
                                    return array([
                                        "msg" => "not found",
                                        "statuscode" => 404
                                    ]);
                                }

                            $city->delete();

                            return array([
                                "msg" => "city was deleted",
                                "statuscode" => 200
                            ]);
                        }
                    catch(\Exception $e)
                        {
                            return array([
                                "err" => $e->getMessage() . " at line " . $e->getMessage(),
                                "statuscode" => 500
                            ]);
                        }
                }

            public function deleteProvinces(string $province)
                {
                    try
                        {
                            $city = CoreProvinceDetailsModel::where("province", $province);

                            if(!$city->first())
                                {
                                    return array([
                                        "msg" => "not found",
                                        "statuscode" => 404
                                    ]);
                                }

                            $city->delete();

                            return array([
                                "msg" => "province was deleted",
                                "statuscode" => 200
                            ]);
                        }
                    catch(\Exception $e)
                        {
                            return array([
                                "err" => $e->getMessage() . " at line " . $e->getMessage(),
                                "statuscode" => 500
                            ]);
                        }
                }

            public function insertNewRecord(array $recored)
                {
                    try
                        {
                            $inserted = CoreProvinceDetailsModel::create($recored);

                            if(!$inserted)
                                {
                                    return array([
                                        "msg" => "not inserted",
                                        "statuscode" => 400
                                    ]);
                                }

                            return response()->json([
                                "msg" => "inserted",
                                "statuscode" => 201
                            ]);
                        }
                    catch(\Exception $e)
                        {
                            return array([
                                "msg" => $e->getMessage() . " at line " . $e->getLine(),
                                "statuscode" => 500
                            ]);
                        }
                }
        }
