<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QcInspection extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'work_order_id',
        'wo_stage_id',
        'inspector_id',
        'sample_size',
        'qty_passed',
        'qty_failed',
        'result',
        'defect_notes',
        'inspected_at',
    ];

    protected $casts = [
        'inspected_at' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function woStage()
    {
        return $this->belongsTo(WorkOrderStage::class, 'wo_stage_id');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }
}