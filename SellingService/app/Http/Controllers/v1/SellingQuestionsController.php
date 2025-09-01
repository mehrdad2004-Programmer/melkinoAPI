<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//services
use App\Services\v1\SellingQuestionsService;

class SellingQuestionsController extends Controller
{
    protected $sellingQuestions;

    public function __construct(SellingQuestionsService $sellingQuestions)
        {
            $this->sellingQuestions = $sellingQuestions;
        }

    public function getSellingQuestions()
        {
            try
                {
                    $data = $this->sellingQuestions->getQuestions();
                    return response()->json($data, 200);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }

    public function insertSellingQuestions(Request $request)
        {
            try
                {
                    //$request->questions will be an array of objects to store new questions
                    foreach($request->questions as $item){
                        /**
                         * @var $inserted will return msg key and status key
                         * if status not equal to 201 it means failing insertion
                         */
                        $inserted = $this->sellingQuestions->insetQuestions(
                            form_id:$request->form_id,
                            newQuestions:$item
                        );

                        if($inserted[0]['statuscode'] != 201)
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

    public function updateSellingQuestions(Request $request)
        {
            try
                {
                    /**
                    * @var $inserted will return msg key and status key
                    * if status not equal to 201 it means failing insertion
                    */
                    foreach($request->questions as $item)
                        {
                            $updated = $this->sellingQuestions->updateQuestions(
                                form_id: $request->form_id,
                                question_id: $request->question_id,
                                newQuestions:$item
                            );

                            if($updated[0]['statuscode'] != 200)
                                {
                                    return response()->json([
                                        "msg" => "not updated",
                                        "statuscode" => 400
                                    ], 400);
                                }
                        }

                        return response()->json([
                            "msg" => "updated",
                            "statuscode" => 200
                        ], 200);
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 200
                    ], 200);
                }
        }

    public function deleteSellingQuestions(Request $request)
        {
            try
                {
                    /**
                    * @var $inserted will return msg key and status key
                    * if status not equal to 201 it means failing insertion
                    */
                    //$request->questions in here must be an array of integers
                    foreach($request->questions as $item)
                        {
                            $deleted = $this->sellingQuestions->deleteQuestions(
                                form_id:$request->form_id,
                                question_id:$item
                            );

                            if($deleted[0]['statuscode'] != 200)
                                {
                                    return response()->json([
                                        "msg" => "not deleted",
                                        "statuscode" => 400
                                    ], 400);
                                }
                            return response()->json([
                                "msg" => "delete",
                                "statuscode" => 200
                            ], 200);
                        }
                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => $e->getMessage() . " at line ". $e->getMessage(),
                        "statuscode" => 500
                    ], 500);
                }
        }
}
