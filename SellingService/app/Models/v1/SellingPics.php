<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;

use App\Models\v1\SellingAnswersForm1Model;

class SellingPics extends Model
{
    protected $table = "selling_pics";

    protected $fillable = [
        "tr_code",
        "picture"
    ];

    public function selling_pics()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, 'tr_code', "tr_code");
        }
}
