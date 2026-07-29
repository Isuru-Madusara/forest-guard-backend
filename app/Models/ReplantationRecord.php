<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReplantationRecord extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'replantation_id';
    protected $guarded = [];

    public function forestArea()
    {
        return $this->belongsTo(ForestArea::class, 'forest_area_id', 'area_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
