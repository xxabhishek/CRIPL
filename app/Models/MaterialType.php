<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialType extends Model
{
    use HasFactory;

    // protected $table = 'material_types';

    protected $fillable = [
        'material_name',
        'density',
    ];

    /**
     * Get the coils associated with this material type.
     */
    public function coils()
    {
        return $this->hasMany(Coil::class, 'material_type_id');
    }
}
