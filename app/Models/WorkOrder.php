<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'wo_number',
        'project_id',
        'product_id',
        'created_by',
        'qty_target',
        'qty_completed',
        'qty_rejected',
        'status',
        'priority',
        'start_date',
        'target_date',
        'actual_end_date',
        'progress_pct',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_date' => 'date',
        'actual_end_date' => 'date',
        'progress_pct' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stages()
    {
        return $this->hasMany(WorkOrderStage::class)->orderBy('sequence_no');
    }

    public function materials()
    {
        return $this->hasMany(WorkOrderMaterial::class)->orderBy('id');
    }
}