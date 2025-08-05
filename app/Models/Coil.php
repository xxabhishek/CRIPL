<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coil extends Model
{

    use HasFactory;

    protected $table = 'coils';

    protected $primaryKey = 'coil_id';

    protected $fillable = [

        'inward_id',

        'crr_no',

        'coil_no',

        'grade_id',

        'material_type_id',

        'thickness',

        'width',

        'net_weight',

        'gross_weight',

        'used_coil',

        'balance_coil',

        'scrap_wt',

        'basic_rate_per_ton',

        'location',

        'remark',

    ];

    /**

     * Get the inward that owns this coil.

     */

    public function inward()
    {
        return $this->belongsTo(Inward::class, 'inward_id');

    }

    /**

     * Get the grade associated with this coil.

     */

    public function grade()
    {

        return $this->belongsTo(Grade::class, 'grade_id');

    }

    /**

     * Get the material type associated with this coil.

     */

    public function materialType()
    {

        return $this->belongsTo(MaterialType::class, 'material_type_id');

    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class, 'manufacturer_id', 'manufacturer_id');
    }


    public function scrapDetails()
{
    return $this->hasMany(ScrapDetail::class, 'coil_id', 'id');
}
}
