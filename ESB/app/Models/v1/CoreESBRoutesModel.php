<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;

class CoreESBRoutesModel extends Model
{
    protected $table = "core_esb_routes";

    protected $fillable = [
        "service",
        "version",
        "prefix",
        "route",
        "method"
    ];
}
