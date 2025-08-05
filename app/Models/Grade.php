<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'grades';
    protected $primaryKey = 'id';
    protected $fillable = ['grade_name'];

    /**
     * Get the coils associated with the grade.
     */
    public function coils()
    {
        return $this->hasMany(Coil::class, 'grade_id', 'id');
    }
}
