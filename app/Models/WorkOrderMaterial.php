<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderMaterial extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'work_order_id',
        'material_id',
        'qty_planned',
        'qty_used',
    ];

    protected $casts = [
        'qty_planned' => 'decimal:3',
        'qty_used' => 'decimal:3',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}