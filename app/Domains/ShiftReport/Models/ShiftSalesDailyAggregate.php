<?php

namespace App\Domains\ShiftReport\Models;

use App\Domains\Creator\Models\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftSalesDailyAggregate extends Model
{
    protected $casts = [
        'shift' => 'integer',
        'gross_cents' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Creator::class);
    }
}
