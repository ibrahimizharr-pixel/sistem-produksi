<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderStage extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'work_order_id',
        'stage_id',
        'work_center_id',
        'sequence_no',
        'weight_pct',
        'qty_target',
        'qty_completed',
        'qty_rejected',
        'status',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'weight_pct' => 'decimal:2',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function stage()
    {
        return $this->belongsTo(ProductionStage::class, 'stage_id');
    }
}