<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'cost_price',
        'sell_price',
        'stock',
        'warranty_months',
    ];

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'cost_price' => 'integer',
            'sell_price' => 'integer',
            'stock' => 'integer',
            'warranty_months' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function hasWarranty(): bool
    {
        return (int) $this->warranty_months > 0;
    }
}