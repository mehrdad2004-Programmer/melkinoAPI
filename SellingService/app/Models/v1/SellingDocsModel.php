<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingDocsModel extends Model
{
    protected $table = "selling_docs";

    protected $fillable = [
        "id_no",
        "place_exp",
        "tr_code"
    ];

    public function selling_docs()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
