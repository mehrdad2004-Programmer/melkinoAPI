<?php

namespace App\Http\Controllers\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\v1\SellingAnswersService;

require_once __DIR__ . "/../../../jdf/jdf.php";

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:s"); //change

                    $all = $request->all();
                    $all['date'] = $date;
                    $all['time'] = $time;
                    $all['ip_address'] = $request->ip();
                    $all['user_agent'] = $request->userAgent();
                    $all['op_type'] = "insert";
                    if($request->form_no == "1")
                        {
                            //only in first form we must generate code , in others, tr_code must be passed
                            $all['tr_code'] = $this->answers->generate_trcode();
                        }

                    $result = $this->answers->insertAnswers(
                        form_no:$request->form_no,
                        answers:$all
                    );
                    
                    if($request->form_no == "1")
                        {
                            return response()->json([
                                "msg" => $result[0]['msg'],
                                "tr_code" => $all['tr_code'],
                                "statuscode" => $result[0]['statuscode']
                            ], $result[0]['statuscode']);    
                        }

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:S"); //change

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:s"); //change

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:s"); //change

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:s"); //change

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
                    $date = jdate('Y/m/d'); //change
                    $time = jdate("H:i:s"); //change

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
                    $date = jdate("Y/m/d"); //change
                    $time = jdate("H:i:s"); //change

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
                    $date = jdate('Y/m/d'); //change
                    $time = jdate('H:i:s'); // change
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
                // First, check if the request has files with key 'pics'
                if (!$request->hasFile('pics')) {
                    return response()->json([
                        "msg" => "file not found to upload",
                        "statuscode" => 400
                    ], 400);
                }
        
                $uploadedFiles = [];
                $errors = [];
        
                // Loop through each file (handles multiple files sent as pics[])
                foreach ($request->file('pics') as $pic) {
                    // Generate unique filename to avoid overwrites
                    $filename = uniqid() . '_' . $pic->getClientOriginalName();
        
                    // Store the file in the 'public' disk, under sellingPics/{tr_code}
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
        
                    // Save to database (do this after upload)
                    $result = $this->answers->sellingPicsAnswer([
                        'picture' => $filename,
                        "tr_code" => $request->tr_code,
                        
                        // add other necessary fields here
                    ]);
                    
                    response()->json([
                        "answer" => $result    
                    ]);
        
                    if (!isset($result[0]['statuscode']) || $result[0]['statuscode'] != 201) {
                        $errors[] = $pic->getClientOriginalName() . " - database insert failed" . " " . $result[0]['msg'];
                    }
                }
        
                // If no files uploaded successfully, return error with details
                if (empty($uploadedFiles)) {
                    return response()->json([
                        "msg" => "No files were uploaded",
                        "errors" => $errors,
                        "statuscode" => 400
                    ], 400);
                }
        
                // Success response
                return response()->json([
                    "msg" => count($uploadedFiles) . " file(s) uploaded successfully",
                    "errors" => $errors, // Send errors if any, but still success overall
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
