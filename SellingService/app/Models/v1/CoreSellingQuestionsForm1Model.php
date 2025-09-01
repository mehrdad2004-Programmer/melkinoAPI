<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\CoreSellingAnswersModel;

class CoreSellingQuestionsForm1Model extends Model
{
    protected $table = "core_selling_questions_form_1";

    protected $fillable = [
        "id",
        "title",
        "question_type",
        "form_type"
    ];
    
    public $timestamps = false;

    public function form1_answers(){
        return $this->hasOne(CoreSellingAnswersModel::class, "form_1_q_id", "id");
    }
}
