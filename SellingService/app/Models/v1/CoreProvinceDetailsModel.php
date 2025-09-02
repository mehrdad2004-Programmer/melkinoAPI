<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;

class CoreProvinceDetailsModel extends Model
{
    protected $table = "core_province_details";

    protected $fillable = [
        "province",
        "city",
        "region"
    ];

    public $timestamps = false;

    protected $hidden = [
        "province",
    ];
}
