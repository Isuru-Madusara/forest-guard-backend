<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForestArea extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'area_id';
    protected $guarded = [];

    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function assignedCompany()
    {
        return $this->belongsTo(Company::class, 'assigned_company_id');
    }

    public function cuttingRequests()
    {
        return $this->hasMany(CuttingRequest::class, 'forest_area_id', 'area_id');
    }
}
