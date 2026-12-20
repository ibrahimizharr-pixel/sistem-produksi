<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'customer_id',
        'manager_id',
        'name',
        'description',
        'status',
        'priority',
        'start_date',
        'target_end_date',
        'actual_end_date',
        'budget',
        'progress_pct',
    ];

    protected $casts = [
        'start_date' => 'date',
        'target_end_date' => 'date',
        'actual_end_date' => 'date',
        'budget' => 'decimal:2',
        'progress_pct' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class)->orderByDesc('id');
    }
}