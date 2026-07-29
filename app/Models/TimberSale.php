<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimberSale extends Model
{
    protected $primaryKey = 'sale_id';
    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function cuttingRequest()
    {
        return $this->belongsTo(CuttingRequest::class, 'request_id', 'request_id');
    }
}
