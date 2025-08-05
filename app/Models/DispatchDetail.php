<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DispatchDetail extends Model
{
    use SoftDeletes;

    protected $table = 'dispatch_details';

    protected $fillable = [
        'dispatch_id',
        'coil_id',
        'dispatch_date',
        'dispatch_weight',
        'actual_dispatch_weight',
        'client_id',
        'vehicle_no',
        'driver_name',
        'driver_mobile',
        'logistic_id',
        'destination',
    ];

    protected $casts = [
        'dispatch_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class, 'dispatch_id');
    }

    public function coil()
    {
        return $this->belongsTo(Coil::class, 'coil_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function logistic()
    {
        return $this->belongsTo(Logistic::class, 'logistic_id');
    }
}