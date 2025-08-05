<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use NunoMaduro\Collision\Adapters\Phpunit\State;

class Client extends Model
{
    protected $table      = 'clients';
    protected $primaryKey = 'client_id';
    protected $fillable   = [
        'client_name',
        'client_code',
        'address',
        'contact_person',
        'email',
        'mobile',
        'client_type_id',
        'acc_no',
        'bank_name',
        'ifsc_code',
        'acc_holder_name',
        'gst_no',
        'pan_no',
        'upload_invoice',
        'state',
        'state_code',
    ];

    protected $casts = [
        'delivery_address' => 'array',
    ];

    public function plants()
    {
        return $this->belongsToMany(Plant::class, 'client_plant', 'client_id', 'plant_id');
    }

    public function clientType()
    {
        return $this->belongsTo(ClientType::class, 'client_type_id', 'id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }

}
