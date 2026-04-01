<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'name',
        'sku',
        'description',
        'price',
        'category',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Many Products → One Supplier
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    // One Product → One Inventory
    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }
}
