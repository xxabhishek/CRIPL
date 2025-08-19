<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'plan_id',
        'process_id',
        'cut_id',
        'user_id',
        'type',
        'dispatch_option',
        'gross_weight',
        'remark',
        'packaging_type',
        'packaging_quantity',
        'dispatched_at',
        'notes',
        'scrap',
        'od',
        'built_up',
        'coil_qty',
        'qty_per_packet',
        'packet_count',
        'created_at',
        'updated_at',
        'crs_bal_weight',
        'ctl_bal_weight',
        'crs_gross_weight',
        'packets', 'vehicle_no',
        'driver_name',
        'driver_mobile',
        'logistic_id',
        'destination',
        'transport_date',
        'driver_mobile',
        'cut_remark',
        'dispatched_wt',
    ];

    protected $casts = [
        'dispatched_at' => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    /**
     * Accessor for gross_weight to format to 3 decimal places.
     *
     * @param  float|string|null  $value
     * @return string|null
     */
    public function getGrossWeightAttribute($value)
    {
        return $value !== null ? number_format((float) $value, 3, '.', '') : null;
    }

    /**
     * Accessor for scrap to format to 4 decimal places.
     *
     * @param  float|string|null  $value
     * @return string|null
     */
    public function getScrapAttribute($value)
    {
        return $value !== null ? number_format((float) $value, 4, '.', '') : null;
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

   public function ctlCut()
{
    return $this->belongsTo(\App\Models\PlanCtlCut::class, 'cut_id', 'ctl_cut_id');
}

public function crsCut()
{
    return $this->belongsTo(\App\Models\PlanCrsCut::class, 'cut_id', 'crs_cut_id');
}





}
