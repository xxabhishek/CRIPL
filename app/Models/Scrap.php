<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scrap extends Model
{
    protected $table = 'scrap';

    protected $fillable = [
        'plan_id',
        'client_id',
        'coil_id',
        'user_id',
        'process_id',
        'process_type',
        'scrap_weight',
        'cut_id',
        'packets',
        'vehicle_details',
        'driver_name',
        'transport_date',
        'destination',
        'status',
    ];



    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function coil()
    {
        return $this->belongsTo(Coil::class, 'coil_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function planProcess()
{
    return $this->belongsTo(PlanProcess::class, 'process_id', 'process_id');
}

// Scrap.php
public function scrapDetails()
{
    return $this->hasMany(ScrapDetail::class, 'scrap_id');
}

}
