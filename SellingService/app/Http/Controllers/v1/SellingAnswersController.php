<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\v1\SellingAnswersService;

class SellingAnswersController extends Controller
{
    public $answers;

    public function __construct()
        {
            $this->answers = new SellingAnswersService();
        }

    public function insertSellingAnswers(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;
                    $all['ip_address'] = $request->ip();
                    $all['user_agent'] = $request->userAgent();
                    $all['op_type'] = "insert";

                    $result = $this->answers->insertAnswers(
                        form_no:$request->form_no,
                        answers:$request->all()
                    );

                    if($result[0]['statuscode'] != 400 || $result[0]['statuscode'] != 500)
                        {
                            return response()->json([
                                "msg" => "inserted",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "not inserted",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function getSellingAnswers(Request $request)
        {
            try
                {
                    $result = $this->answers->getAnswers();

                    if($result[0]['statuscode'] != 200)
                        {
                            return response()->json([
                                "msg" => "not get",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "success",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function deleteSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;
                    $all['ip_address'] = $request->ip();
                    $all['user_agent'] = $request->userAgent();
                    $all['op_type'] = "delete";

                    $result = $this->answers->deleteAnswers(
                        info:$all
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "not deleted",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "deleted",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function updateSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;
                    $all['ip_address'] = $request->ip();
                    $all['user_agent'] = $request->userAgent();
                    $all['op_type'] = "update";

                    $result = $this->answers->updateAnswers(
                        form_no:$request->form_no,
                        tr_code:$request->tr_code,
                        newAnswers:$all
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "unseccessful",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "successful",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function workflowInsertSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;

                    $result = $this->answers->workflowInsertAnswers(
                        info:$all
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "unseccessful",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "successful",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function workflowDeleteSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();

                    $result = $this->answers->workflowDeleteAnswer(
                        id:(integer)$request->id
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "unseccessful",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "successful",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function eventInsertSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;

                    $result = $this->answers->eventsInsertAnswer(
                        tr_code:$request->tr_code,
                        info:$all
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "unseccessful",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "successful",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function eventDeleteSellingAnswer(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; //change

                    $all = $request->all();

                    $result = $this->answers->eventsDeleteAnswer(
                        id:(integer)$request->id
                    );

                    if($result[0]['statuscode'] !== 400 || $result[0]['statuscode'] !== 500)
                        {
                            return response()->json([
                                "msg" => "unseccessful",
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);
                        }

                    return response()->json([
                        "msg" => "successful",
                        "statuscode" => $result[0]['statuscode']
                    ], $result[0]['statuscode']);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

}
