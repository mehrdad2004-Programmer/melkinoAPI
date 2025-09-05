<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\v1\SellingAnswersService;
use Illuminate\Support\Facades\Redis;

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
                        answers:$all
                    );

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

                    return response()->json([
                        "msg" => $result[0]['msg'],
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
                    $all['form_no'] = "entire";

                    $result = $this->answers->deleteAnswers(
                        tr_code:$request->tr_code,
                        info:$all
                    );

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

                    return response()->json([
                        "msg" => $result[0]['msg'],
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
                        id:(int)$request->id
                    );

                    return response()->json([
                        "msg" => $result[0]['msg'],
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

    public function sellingDocsUpload(Request $request)
        {
            try
                {
                    $date = "0000"; //change
                    $time = "0000"; // change
                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;
                    $all['op_type'] = "uploadAuthDocs";
                    $all['form_no'] = "entire";
                    $all['ip_address'] = $request->ip();
                    $all['user_agent'] = $request->userAgent();

                    if($request->hasFile("card"))
                        {
                            $file = $request->file("card");
                            $uploaded = $file->storeAs("sellingDocs", $request->tr_code . "." . $file->getClientOriginalExtension(), "public");
                            if(!$uploaded)
                                {
                                    return response()->json([
                                        "msg" => "not uploaded",
                                        "statuscode" => 400
                                    ], 400);
                                }

                            $result = $this->answers->sellingDocsAnswer($all);

                            return response()->json([
                                "msg" => $result[0]['msg'],
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]["statuscode"]);
                        }

                    return response()->json([
                        "msg" => "file not found to upload",
                        "statuscode" => 400
                    ], 400);

                }
            catch(\Exception $e)
                {
                    return response()->json([
                        "err" => "in cotroller, " . $e->getMessage() . " at line " . $e->getLine(),
                        "statuscode" => 500
                    ], 500);
                }
        }



    public function sellingPicsUpload(Request $request)
    {
        try {
            // Check if files exist
            if (!$request->hasFile('pics')) {
                return response()->json([
                    "msg" => "file not found to upload",
                    "statuscode" => 400
                ], 400);
            }

            $uploadedFiles = [];
            $errors = [];

            // Loop through each file
            foreach ($request->file('pics') as $pic) {
                // Generate unique filename to avoid overwrites
                $filename = uniqid() . '_' . $pic->getClientOriginalName();

                // Store the file
                $uploaded = $pic->storeAs(
                    "sellingPics/" . $request->tr_code,
                    $filename,
                    "public"
                );

                if (!$uploaded) {
                    $errors[] = $pic->getClientOriginalName() . " failed to upload";
                    continue; // Continue with other files
                }

                $uploadedFiles[] = $uploaded;

                // Save to database (you might want to do this after all files are uploaded)
                $result = $this->answers->sellingPicsAnswer([
                    'tr_code' => $request->tr_code,
                    'picture' => $filename,
                    // add other necessary fields
                ]);

                if ($result[0]['statuscode'] != 201) {
                    $errors[] = $pic->getClientOriginalName() . " - database insert failed";
                }
            }

            // Check if any files were uploaded successfully
            if (empty($uploadedFiles)) {
                return response()->json([
                    "msg" => "No files were uploaded",
                    "errors" => $errors,
                    "statuscode" => 400
                ], 400);
            }

            // Return success response
            return response()->json([
                "msg" => count($uploadedFiles) . " file(s) uploaded successfully",
                "statuscode" => 201
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                "msg" => "in controller, " . $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
}
