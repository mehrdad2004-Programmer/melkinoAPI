<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingWorkFlowModel extends Model
{
    protected $table = "selling_work_flow";

    protected $fillable = [
        "sender",
        "receptor",
        "date",
        "time",
        "tr_code",
        "description"
    ];

    public function selling_workflow()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
