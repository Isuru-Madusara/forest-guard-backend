<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    protected $primaryKey = 'violation_id';
    protected $guarded = [];

    public function forestArea()
    {
        return $this->belongsTo(ForestArea::class, 'forest_area_id', 'area_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
