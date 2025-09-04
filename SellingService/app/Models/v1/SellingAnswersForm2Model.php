<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;
use App\Models\v1\SellingAnswersForm1Model;

class SellingAnswersForm2Model extends Model
{
    protected $table = "selling_answers_form_2";

    protected $fillable = [
        "meter",
        "bedroom_no",
        "building_age",
        "license_status",
        "land_property",
        "floors",
        "unit_per_floor",
        "land_direction",
        "cash_budget",
        "rebuild",
        "cooling",
        "heating",
        "floor_type",
        "wc",
        "total_price",
        "meter_price",
        "floor_meter",
        "balconey_meter",
        "dahane_meter",
        "ground_meter",
        "building_ground_meter",
        "meter_on_ground",
        "land_usage",
        "tr_code",
    ];

    public function selling_form2()
        {
            return $this->belongsTo(SellingAnswersForm1Model::class, "tr_code", "tr_code");
        }
}
