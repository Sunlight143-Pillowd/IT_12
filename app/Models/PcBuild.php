<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PcBuild extends Model
{
    use HasFactory;

    protected $fillable = [
        'build_number',
        'customer_name',
        'customer_email',
        'employee_id',
        'user_id',
        'status',
        'total_cost',
        'estimated_cost',
        'notes',
        'product_id',
        'sold_at',
        'expires_at',
        'product_photo_path',
        'before_photo_path',
        'after_photo_path',
        'stock_deducted_at',
    ];

    protected $casts = [
        'total_cost' => 'float',
        'estimated_cost' => 'float',
        'sold_at' => 'datetime',
        'expires_at' => 'datetime',
        'stock_deducted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PcBuildItem::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(StockReservation::class);
    }

    public function sale(): HasOne
    {
        return $this->hasOne(Sale::class);
    }
}
