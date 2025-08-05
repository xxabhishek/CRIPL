<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnderProductionCut extends Model
{
    protected $table    = 'under_production_cuts';
    protected $fillable = [
        'process_id',
        'plan_id',
        'weight',
        'gross_weight',
        'cut_id',
        'cut_type',
        'prod_qty',
        'prod_weight',
        'bal_weight',
        'packets',
        'dispatch_status',
        'qty_per_packet'
    ];

    public function planProcess()
    {
        return $this->belongsTo(PlanProcess::class, 'process_id', 'process_id');
    }
}
