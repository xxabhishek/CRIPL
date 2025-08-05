<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScrapDetail extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'scrap_id', 'coil_id', 'client_id', 'scrap_weight', 'actual_dispatch_weight',
        'scrap_dispatch_date', 'vehicle_no', 'driver_name', 'driver_mobile', 'logistic_id',
    ];

    public function coil()
    {
        return $this->belongsTo(Coil::class, 'coil_id');
    }

    protected $dates = ['scrap_dispatch_date', 'deleted_at'];
}
