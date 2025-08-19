<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanCrsCut extends Model
{
    protected $primaryKey = 'crs_cut_id';
    protected $table = 'plan_crs_cuts';
    protected $fillable = [
        'process_id',
        'cut_width',
        'quantity',
        'weight',
        'prod_qty',
        'current_weight',
        'bal_weight',
        'crs_bal_weight',
        'recreatewidth',
    ];

    public function planProcess()
    {
        return $this->belongsTo(PlanProcess::class, 'process_id', 'process_id');
    }

    public function underProduction()
    {
        return $this->hasOne(UnderProductionCut::class, 'cut_id', 'crs_cut_id')->where('cut_type', 'crs');
    }

    public function setCrsBalWeightAttribute($value)
    {
        if ($value < 0) {
            throw new \Exception('CRS balance weight cannot be negative.');
        }
        $this->attributes['crs_bal_weight'] = $value;
    }

    public function underProductionCuts()
    {
        return $this->hasMany(UnderProductionCut::class, 'cut_id', $this->getKeyName());
    }
    public function scrap()
    {
        return $this->hasOne(Scrap::class, 'cut_id', 'crs_cut_id')
            ->where('process_type', 'crs');
    }

    public function dispatch()
    {
        return $this->hasOne(Dispatch::class, 'cut_id', 'crs_cut_id')
            ->where('type', 'crs')
            ->where('dispatch_option', 'dispatch');
    }

    public function ctlCuts()
    {
        return $this->hasMany(PlanCtlCut::class, 'crs_id', 'crs_cut_id');
    }

    //     public function process()
// {
//     return $this->belongsTo(Process::class, 'process_id');
// }

}
