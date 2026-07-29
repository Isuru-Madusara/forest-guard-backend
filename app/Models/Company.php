<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'company_name',
        'registration_number',
        'address',
        'contact_person',
        'contact_phone',
        'approval_status',
        'approved_by',
        'approved_at',
        'assigned_officer_id',
        'latitude',
        'longitude',
        'coordinates',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function cuttingRequests()
{
    return $this->hasMany(
        CuttingRequest::class,
        'company_id',
        'id'
    );
}

    public function replantationRecords()
    {
        return $this->hasMany(ReplantationRecord::class);
    }

    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    public function forestAreas()
    {
        return $this->hasMany(ForestArea::class, 'assigned_company_id');
    }
}
