<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function getTotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    public function getVariantLabelAttribute(): ?string
    {
        if ($this->variant_name && $this->variant_name !== 'Default Variant') {
            return $this->variant_name;
        }

        $attributes = array_filter([
            $this->variant?->color?->name ? 'Color: ' . $this->variant->color->name : null,
            $this->variant?->size?->name ? 'Size: ' . $this->variant->size->name : null,
        ]);

        return $attributes === [] ? null : implode(' | ', $attributes);
    }
}
