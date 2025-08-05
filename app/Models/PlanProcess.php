<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanProcess extends Model
{
    protected $primaryKey = 'process_id';

    protected $table = 'plan_processes';

    protected $fillable = [
        'plan_id',
        'process_type',
        'line_id',
        'is_dependent',
        'dependent_index',
        'is_packing_details',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id', 'id');
    }

    public function crsCuts()
    {
        return $this->hasMany(PlanCrsCut::class, 'process_id', 'process_id');
    }

    public function ctlCuts()
    {
        return $this->hasMany(PlanCtlCut::class, 'process_id', 'process_id');
    }

    public function underProductionCuts()
    {
        return $this->hasMany(UnderProductionCut::class, 'process_id', 'process_id');
    }

    public function dispatches()
    {
        return $this->hasMany(Dispatch::class, 'process_id', 'process_id');
    }

    
}
