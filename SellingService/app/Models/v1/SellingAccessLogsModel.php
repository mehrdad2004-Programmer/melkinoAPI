<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingAccessLogsModel extends Model
{
    protected $table = "selling_access_logs";

    protected $fillable = [
        "tr_code",
        "form_no",
        "username",
        "ip_address",
        "user_agent",
        "op_type",
        "date",
        "time"
    ];

    public function selling_access()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
