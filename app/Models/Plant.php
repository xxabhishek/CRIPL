<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * The clients associated with the plant.
     */
    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_plant', 'plant_id', 'client_id');
    }
}
