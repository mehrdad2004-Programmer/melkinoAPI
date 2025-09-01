<?php
    namespace App\Services\v1;

    use App\Models\v1\CoreSellingQuestionsForm1Model;
    use App\Models\v1\CoreSellingQuestionsForm2Model;
    use App\Models\v1\CoreSellingQuestionsForm3Model;

    class SellingQuestionsService{

        public function getQuestions() : array
            {
                $form1 = CoreSellingQuestionsForm1Model::with([
                    "form1_answers"
                ])->get();

                $form2 = CoreSellingQuestionsForm2Model::with([
                    "form2_answers"
                ])->get();

                $form3 = CoreSellingQuestionsForm3Model::with([
                    "form3_answers"
                ])->get();

                return array([
                    "form1" => $form1,
                    "form2" => $form2,
                    "form3" => $form3
                ]);
            }

        public function insetQuestions(int $form_id, array $newQuestions)
            {
                try
                    {
                        switch($form_id)
                            {
                                case 1:
                                    CoreSellingQuestionsForm1Model::insert($newQuestions);
                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);

                                case 2:
                                    CoreSellingQuestionsForm2Model::insert($newQuestions);
                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);

                                case 3:
                                    CoreSellingQuestionsForm3Model::insert($newQuestions);
                                    return array([
                                        "msg" => "inserted",
                                        "statuscode" => 201
                                    ]);
                            }
                    }
                catch(\Exception $e)
                    {
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ], 500);
                    }
            }


        public function updateQuestions(int $form_id, int $question_id, array $newQuestions)
            {
                try
                    {
                        switch($form_id)
                            {
                                case 1:
                                    CoreSellingQuestionsForm1Model::where("id", $question_id)->update($newQuestions);
                                    return array([
                                        "msg" => "updated",
                                        "statuscode" => 200
                                    ]);
                                case 2:
                                    CoreSellingQuestionsForm2Model::where("id", $question_id)->update($newQuestions);
                                    return array([
                                        "msg" => "updated",
                                        "statuscode" => 200
                                    ]);
                                case 3:
                                    CoreSellingQuestionsForm3Model::where("id", $question_id)->update($newQuestions);
                                    return array([
                                        "msg" => "updated",
                                        "statuscode" => 200
                                    ]);
                            }
                    }
                catch(\Exception $e)
                    {
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }

        public function deleteQuestions(int $form_id, int $question_id)
            {
                try
                    {
                        switch($form_id)
                            {
                                case 1:
                                    $question = CoreSellingQuestionsForm1Model::findOrFail($question_id);
                                    $question->delete();

                                    return array([
                                        "msg" => "deleted",
                                        "statuscode" => 200
                                    ]);
                                case 2:
                                    $question = CoreSellingQuestionsForm2Model::findOrFail($question_id);
                                    $question->delete();

                                    return array([
                                        "msg" => "deleted",
                                        "statuscode" => 200
                                    ]);

                                case 3:
                                    $question = CoreSellingQuestionsForm3Model::findOrFail($question_id);
                                    $question->delete();

                                    return array([
                                        "msg" => "deleted",
                                        "statuscode" => 200
                                    ]);
                            }
                    }
                catch(\Exception $e)
                    {
                        return array([
                            "err" => $e->getMessage() . " at line " . $e->getLine(),
                            "statuscode" => 500
                        ]);
                    }
            }
    }
