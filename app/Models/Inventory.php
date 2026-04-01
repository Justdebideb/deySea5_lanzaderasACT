<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'reorder_level',
        'location',
        'last_restocked_at',
    ];

    protected $casts = [
        'last_restocked_at' => 'datetime',
        'quantity'          => 'integer',
        'reorder_level'     => 'integer',
    ];

    // One Inventory → One Product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Computed: is stock low?
    public function getLowStockAttribute(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    protected $appends = ['low_stock'];
}
