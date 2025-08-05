<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manufacturer extends Model
{
    protected $table      = 'manufacturers';
    protected $primaryKey = 'manufacturer_id';
    protected $fillable   = [
        'manufacturer_name', 'manufacturer_code', 'client_type_id',
        'address', 'contact_person', 'email', 'mobile',
        'plant_id',
    ];

    public function clientType()
    {
        return $this->belongsTo(ClientType::class, 'client_type_id', 'id');
    }
}
