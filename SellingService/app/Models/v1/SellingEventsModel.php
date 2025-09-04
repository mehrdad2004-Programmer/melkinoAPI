<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingEventsModel extends Model
{
    protected $table = "selling_events";

    protected $fillable = [
        "username",
        "tr_code",
        "event",
        "date",
        "time",
    ];

    public function selling_events()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
