<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class PlanCtlCut extends Model
{
    protected $primaryKey = 'ctl_cut_id';
    protected $table      = 'plan_ctl_cuts';
    protected $fillable   = [
        'process_id',
        'dependent_index',
        'cut_width',
        'cut_length',
        'quantity',
        'weight',
        'prod_qty',
        'current_weight',
        'bal_weight',
        'ctl_bal_weight',
        'crs_id'
    ];

    public function planProcess()
    {
        return $this->belongsTo(PlanProcess::class, 'process_id', 'process_id');
    }

    public function underProduction()
    {
        return $this->hasOne(UnderProductionCut::class, 'cut_id', 'ctl_cut_id')->where('cut_type', 'ctl');
    }

    public function setCtlBalWeightAttribute($value)
    {
        if ($value < 0) {
            throw new \Exception('CTL balance weight cannot be negative.');
        }
        $this->attributes['ctl_bal_weight'] = $value;
    }

    public function crsCut()
    {
        return $this->belongsTo(PlanCrsCut::class, 'crs_id', 'crs_cut_id');
    }

    public function underProductionCuts()
    {
        return $this->hasMany(UnderProductionCut::class, 'cut_id', $this->getKeyName());
    }

    public function packingList()
{
    return $this->hasOne(\App\Models\CtlPackingList::class, 'cut_id', 'ctl_cut_id')
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                          ->from('plan_processes')
                          ->whereColumn('plan_processes.plan_id', 'ctl_packing_list.plan_id')
                          ->where('plan_processes.process_id', $this->process_id);
                });
}

public function scrap()
{
    return $this->hasOne(Scrap::class, 'cut_id', 'ctl_cut_id')
                ->where('process_type', 'ctl');
}

public function dispatch()
{
    return $this->hasOne(Dispatch::class, 'cut_id', 'ctl_cut_id')
                ->where('type', 'ctl')
                ->where('dispatch_option', 'dispatch');
}
}