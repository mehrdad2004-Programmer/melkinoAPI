<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\CoreSellingAnswersModel;

class CoreSellingQuestionsForm3Model extends Model
{
    protected $table = "core_selling_questions_form_3";

    protected $fillable = [
        "id",
        "title",
        "question_type",
        "form_type"
    ];

    public $timestamps = false;

    public function form3_answers(){
        return $this->hasOne(CoreSellingAnswersModel::class, "form_3_q_id", "id");
    }
}
