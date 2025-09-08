<?php

namespace App\Models\v1;

use Illuminate\Database\Eloquent\Model;

use App\Models\v1\SellingAnswersForm2Model;
use App\Models\v1\SellingAnswersForm3Model;
use App\Models\v1\SellingAccessLogsModel;
use App\Models\v1\SellingWorkFlowModel;
use App\Models\v1\SellingEventsModel;
use App\Models\v1\SellingDocsModel;
use App\Models\v1\SellingPics;

class SellingAnswersForm1Model extends Model
{
    protected $table = "selling_answers_form_1";

    protected $fillable = [
        "owner_fname",
        "owner_lname",
        "owner_phone",
        "land_type",
        "region",
        "province",
        "city",
        "street",
        "alley",
        "number",
        "unit",
        "rahn",
        "ejare",
        "rahn_kamel",
        "tr_code",
        "type",
        "status",
        "title",
        "view_permission"
    ];

    public function selling_form2()
        {
            return $this->hasOne(SellingAnswersForm2Model::class, "tr_code", "tr_code");
        }

    public function selling_form3()
        {
            return $this->hasOne(SellingAnswersForm3Model::class, "tr_code", "tr_code");
        }

    public function selling_events()
        {
            return $this->hasMany(SellingEventsModel::class, "tr_code", "tr_code");
        }

    public function selling_workflow()
        {
            return $this->hasMany(SellingWorkFlowModel::class, "tr_code", "tr_code");
        }

    public function selling_access()
        {
            return $this->hasMany(SellingAccessLogsModel::class, "tr_code", "tr_code");
        }

    public function selling_pics()
        {
            return $this->hasMany(SellingPics::class, "tr_code", "tr_code");
        }

    public function selling_docs()
        {
            return $this->hasMany(SellingDocsModel::class, "tr_code", "tr_code");
        }


}
