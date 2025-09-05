<?php
namespace App\Services\v1;

use App\Models\v1\SellingAccessLogsModel;
use App\Models\v1\SellingAnswersForm1Model;
use App\Models\v1\SellingAnswersForm2Model;
use App\Models\v1\SellingAnswersForm3Model;
use App\Models\v1\SellingDocsModel;
use App\Models\v1\SellingWorkFlowModel;
use App\Models\v1\SellingEventsModel;
use App\Models\v1\SellingPics;

use Illuminate\Support\Facades\DB;

    class SellingAnswersService{

        public function insertAnswers(string $form_no, array $answers)
            {
                try
                    {
                        switch($form_no)
                            {
                                case "1":
                                    DB::beginTransaction();
                                    SellingAnswersForm1Model::create($answers);
                                    SellingAccessLogsModel::create($answers);
                                    DB::commit();

                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);

                                case "2":
                                    DB::beginTransaction();
                                    SellingAnswersForm2Model::create($answers);
                                    SellingAccessLogsModel::create($answers);
                                    DB::commit();

                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);

                                case "3":
                                    DB::beginTransaction();
                                    SellingAnswersForm3Model::create($answers);
                                    SellingAccessLogsModel::create($answers);
                                    DB::commit();

                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);
                            }
                    }
                catch(\Exception $e)
                    {
                        return array([
                            "msg" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function getAnswers(int $perpgage = 10)
            {
                try
                    {
                        $data = SellingAnswersForm1Model::with([
                            "selling_form2",
                            "selling_form3",
                            "selling_workflow",
                            "selling_access" => function($query){
                                $query->where("op_type", "!=", "delete");
                            },
                            "selling_events",
                            "selling_pics",
                            "selling_docs"
                        ])->orderBy("id", "desc")->paginate($perpgage);

                        return array([
                            "data" => $data,
                            "statuscode" => 200
                        ]);
                    }
                catch(\Exception $e)
                    {
                        DB::rollBack();
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getMessage(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function deleteAnswers(array $info)
            {
                // answers file must not be deleted, only create a row in selling_access_logs table
                // with op_type of delete and then won't be shown
                try
                    {
                        $deleted = SellingAccessLogsModel::create($info);
                        if(!$deleted)
                            {
                                return array([
                                    "msg" => "was not deleted",
                                    "statuscode" => 400
                                ]);
                            }

                        return array([
                            "msg" => "deleted",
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


        public function updateAnswers(string $form_no,string $tr_code, array $newAnswers)
            {
                try
                    {
                        $data = SellingAccessLogsModel::where("tr_code", $tr_code)->first();
                        if($data->op_type == "delete")
                            {
                                return array([
                                    "msg" => "has been deleted",
                                    "statuscode" => 400
                                ]);
                            }

                        switch($form_no)
                            {
                                case "1":
                                    DB::beginTransaction();
                                    SellingAnswersForm1Model::where("tr_code", $tr_code)
                                        ->update($newAnswers);
                                    SellingAccessLogsModel::create($newAnswers);
                                    DB::commit();
                                    return array([
                                        "msg" => "updated form1",
                                        "statuscode" => 200
                                    ]);
                            }
                    }
                catch(\Exception $e)
                    {
                        DB::rollBack();
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function workflowInsertAnswers(array $info)
            {
                //out of service, never been used
                try
                    {
                        DB::beginTransaction();
                        SellingWorkFlowModel::create($info);
                        DB::commit();

                        return array([
                            "msg" => "refered successfully",
                            "statuscode" => 201
                        ]);

                    }
                catch(\Exception $e)
                    {
                        DB::rollBack();
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function workflowGetAnswers(int $perpgage = 10)
            {
                //get a set of paginations to use
                try
                    {
                        $this->getAnswers();
                    }
                catch(\Exception $e)
                    {
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function workflowDeleteAnswer(int $id)
            {
                //delete a row in selling_work_flow table
                try
                    {
                        $deleted = SellingWorkFlowModel::where("id", $id)->delete();

                        if(!$deleted)
                            {
                                return array([
                                    "msg" => "not deleted",
                                    "statuscode" => 400
                                ]);
                            }
                        return array([
                            "msg" => "deleted",
                            "statuscode" => 200
                        ]);
                    }
                catch(\Exception $e)
                    {
                        return response()->json([
                            "err" => $e->getMessage() . " at line " . $e->getMessage(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function eventsInsertAnswer(string $tr_code, array $info)
            {
                try
                    {
                        $inserted = SellingEventsModel::created($info);
                        if(!$inserted)
                            {
                                return array([
                                    "msg" => "not inserted",
                                    "statuscode" => 400
                                ]);
                            }

                        return array([
                            "msg" => "inserted",
                            "statuscode" => 201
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

        public function eventsDeleteAnswer(int $id){
            try
                {
                    $deleted = SellingEventsModel::where("id", $id)->delete();

                    if(!$deleted)
                        {
                            return array([
                                "msg" => "not deleted",
                                "statuscode" => 400
                            ]);
                        }
                    return array([
                        "msg" => "deleted",
                        "statsucode" => 200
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

    public function sellingDocsAnswer(array $info)
        {
            try
                {
                    DB::beginTransaction();
                    SellingDocsModel::create($info);
                    SellingAccessLogsModel::create($info);
                    DB::commit();

                    return array([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ]);
                }
            catch(\Exception $e)
                {
                    DB::rollBack();
                    return array([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ]);
                }
        }

    public function sellingPicsAnswer(array $info)
        {
            try
                {
                    DB::beginTransaction();
                    SellingPics::create($info);
                    DB::commit();

                    return array([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ]);
                }
            catch(\Exception $e)
                {
                    DB::rollBack();
                    return array([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ]);
                }
        }

    }
