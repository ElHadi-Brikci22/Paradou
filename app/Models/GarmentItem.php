<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GarmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'garment_target_id',
        'garment_subcategory_id',
        'name',
        'image_path',
        'standard_weight',
        'unit_type',
        'is_carpet',
        'pieces_count'
    ];

    protected $casts = [
        'is_carpet' => 'boolean',
        'pieces_count' => 'integer',
    ];

    public function isCarpet(): bool
    {
        $nameLower = mb_strtolower($this->name ?? '');
        if (str_contains($nameLower, 'lit') 
            || str_contains($nameLower, 'bain') 
            || str_contains($nameLower, 'prier') 
            || str_contains($nameLower, 'priere') 
            || str_contains($nameLower, 'prière')
            || str_contains($nameLower, 'decent') 
            || str_contains($nameLower, 'descend')) {
            return false;
        }

        if ($this->unit_type === 'piece' && !$this->is_carpet) {
            return false;
        }

        return (bool) ($this->is_carpet 
            || $this->unit_type === 'm2' 
            || stripos($this->name, 'tapis') !== false 
            || stripos($this->name, 'm²') !== false 
            || stripos($this->name, 'm2') !== false);
    }

    public function getStandardWeightKgAttribute()
    {
        return $this->standard_weight ? round(floatval($this->standard_weight) / 1000, 3) : 0;
    }

    public function garmentTarget()
    {
        return $this->belongsTo(GarmentTarget::class);
    }

    public function garmentSubcategory()
    {
        return $this->belongsTo(GarmentSubcategory::class);
    }

    public function servicePrices()
    {
        return $this->hasMany(ServicePrice::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
