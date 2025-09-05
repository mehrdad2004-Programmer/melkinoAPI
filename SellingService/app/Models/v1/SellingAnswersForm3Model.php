<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingAnswersForm3Model extends Model
{
    protected $table = "selling_answers_form_3";

    protected $fillable = [
        "reason",
        "fast_price",
        "visiting_time",
        "deadline",
        "how_long",
        "customers_number",
        "why_not",
        "favorite_neighbor",
        "tr_code"
    ];

    public function selling_form3()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
