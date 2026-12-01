<?php

namespace App\Domains\Sale\Models;

use App\Domains\Creator\Models\Creator;
use App\Domains\Sale\Enums\SaleStatus;
use Database\Factories\SaleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'external_id',
        'status',
        'gross_cents',
        'sold_at',
        'shift',
        'shift_date',
    ];

    protected $casts = [
        'status' => SaleStatus::class,
        'gross_cents' => 'integer',
        'sold_at' => 'immutable_datetime',
        'shift' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Creator::class);
    }

    protected static function newFactory(): SaleFactory
    {
        return SaleFactory::new();
    }
}
