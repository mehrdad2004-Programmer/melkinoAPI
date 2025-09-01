<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\CoreSellingQuestionsForm1Model;
use App\Models\v1\CoreSellingQuestionsForm2Model;
use App\Models\v1\CoreSellingQuestionsForm3Model;

class CoreSellingAnswersModel extends Model
{
    protected $table = "core_selling_answers";

    protected $fillable = [
        "form_1_q_id",
        "form_2_q_id",
        "form_3_q_id",
        "answer"
    ];

    public $timestamps = false;

    public function form1_answers(){
        return $this->belongsTo(CoreSellingQuestionsForm1Model::class, "id", "form_1_q_id");
    }

    public function form2_answers(){
        return $this->belongsTo(CoreSellingQuestionsForm2Model::class, "id", "form_2_q_id");
    }

    public function form3_answers(){
        return $this->belongsTo(CoreSellingQuestionsForm3Model::class, "id", "form_3_q_id");
    }
}
