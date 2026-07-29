<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuttingRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_id';

    protected $guarded = [];

public function company()
{
    return $this->belongsTo(
        Company::class,
        'company_id',
        'id'
    );
}

    public function forestArea()
    {
        return $this->belongsTo(
            ForestArea::class,
            'forest_area_id',
            'area_id'
        );
    }
}