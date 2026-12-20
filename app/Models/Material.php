<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'unit',
    ];

    public function workOrderMaterials()
    {
        return $this->hasMany(WorkOrderMaterial::class);
    }
}