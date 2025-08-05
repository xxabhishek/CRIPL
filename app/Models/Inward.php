<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inward extends Model
{

    use HasFactory;

    protected $primaryKey = 'inward_id';

    protected $fillable = [

        'plant_id',

        'inward_code',

        'inward_date',

        'client_id',

        'manufacturer_id',

        'invoice_no',

        'invoice_date',

        'grn_no',

        'challan_no',

        'challan_date',

        'upload_invoice',

        'hsn_code',

        'vehicle_registration_number',

    ];

    public function plant()
    {

        return $this->belongsTo(Plant::class, 'plant_id');

    }

    public function client()
    {

        return $this->belongsTo(Client::class, 'client_id');

    }

    public function manufacturer()
    {

        return $this->belongsTo(Manufacturer::class, 'manufacturer_id');

    }

    public function coils()
    {

        return $this->hasMany(Coil::class, 'inward_id','inward_id');

    }


    public function plans()
{
    return $this->hasMany(Plan::class, 'inward_id', 'inward_id');
}
}
