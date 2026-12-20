<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRouting extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'stage_id',
        'sequence_no',
        'weight_pct',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stage()
    {
        return $this->belongsTo(ProductionStage::class, 'stage_id');
    }
}