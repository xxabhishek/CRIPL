<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CtlPackingList extends Model
{
    use SoftDeletes;

    protected $table = 'ctl_packing_list';

    protected $fillable = [
        'plan_id',
        'cut_id',
        'per_packet_qty',
        'partial_packet_qty',
        'complete_packet_count',
        'partial_packet_count',
        'complete_packet_wt',
        'partial_packet_wt',
    ];

    protected $casts = [
        'plan_id' => 'integer',
        'cut_id' => 'integer',
        'per_packet_qty' => 'integer',
        'partial_packet_qty' => 'integer',
        'complete_packet_count' => 'integer',
        'partial_packet_count' => 'integer',
        'complete_packet_wt' => 'float',
        'partial_packet_wt' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationship with Plan
     */
    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /**
     * Relationship with PlanCtlCut
     */
    public function ctlCut()
    {
        return $this->belongsTo(PlanCtlCut::class, 'cut_id', 'ctl_cut_id');
    }
}
