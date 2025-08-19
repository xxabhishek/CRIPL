<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'client_id',
        'coil_id',
        'inward_id',
        'grade_id',
        'total_used_weight',
        'total_scrap',
        'balance_weight',
        'status',
        'reject_reason',
        'dispatch_status',
        'dispatch_notes',
    ];

    protected $casts = [
        'total_used_weight' => 'decimal:3',
        'total_scrap'       => 'decimal:3',
        'balance_weight'    => 'decimal:3',
    ];

    // public function client()
    // {
    //     return $this->belongsTo(Client::class, 'client_id', 'client_id');
    // }

    // public function coil()
    // {
    //     return $this->belongsTo(Coil::class, 'coil_id', 'coil_id');
    // }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id', 'id');
    }

    public function processes()
    {
        return $this->hasMany(PlanProcess::class, 'plan_id', 'id');
    }

    public function inward()
    {
        return $this->belongsTo(Inward::class, 'inward_id', 'inward_id');
    }

    // public function dispatches()
    // {
    //     return $this->belonsTo(Dispatch::class, 'plan_id', 'id');
    // }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'client_id');
    }

    public function coil()
    {
        return $this->belongsTo(Coil::class, 'coil_id', 'coil_id');
    }

    public function dispatches()
    {
        return $this->hasMany(Dispatch::class, 'plan_id');
    }

    // CRS Balance Weight
    public function getCrsBalWeightAttribute()
    {
        return $this->processes
            ->where('process_type', 'crs')
            ->flatMap->crsCuts
            ->sum('crs_bal_weight'); // use 'bal_weight' if your column is named that
    }

    // CTL Balance Weight
    public function getCtlBalWeightAttribute()
    {
        return $this->processes
            ->where('process_type', 'ctl')
            ->flatMap->ctlCuts
            ->sum('ctl_bal_weight'); // use 'bal_weight' if your column is named that
    }

    // New relationship for under_production_cuts
    public function underProductionCuts()
    {
        return $this->hasMany(UnderProductionCut::class, 'plan_id');
    }

    public function scraps()
    {
        return $this->hasMany(Scrap::class, 'plan_id');
    }

    public function ctlCuts()
    {
        return $this->hasMany(PlanCtlCut::class, 'plan_id', 'id');
    }


}
