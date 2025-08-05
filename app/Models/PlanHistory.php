<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanHistory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table      = 'plan_histoy';
    protected $primaryKey = 'id';

    protected $fillable = [
        'old_plan_id',
        'new_plan_id',
        'coil_id',
        'crs_cut_id'
    ];

     public function coil()
    {
        return $this->belongsTo(Coil::class, 'coil_id', 'coil_id');
    }

     public function old_plan()
    {
        return $this->belongsTo(Plan::class, 'id', 'id');
    }
     public function new_plan()
    {
        return $this->belongsTo(Plan::class, 'id', 'id');
    }
     public function crs_cut()
    {
        return $this->belongsTo(PlanCrsCut::class, 'crs_cut_id', 'crs_cut_id');
    }



}
