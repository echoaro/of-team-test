<?php

namespace App\Domains\Creator\Models;

use App\Domains\Sale\Models\Sale;
use Database\Factories\CreatorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Creator extends Model
{
    use HasFactory;

    protected $fillable = [
        'external_id',
        'name',
        'is_connected',
        'synced_until',
        'sync_started_at',
        'sync_since',
        'sync_marker',
    ];

    protected $casts = [
        'is_connected' => 'boolean',
        'synced_until' => 'immutable_datetime',
        'sync_started_at' => 'immutable_datetime',
        'sync_since' => 'immutable_datetime',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    protected static function newFactory(): CreatorFactory
    {
        return CreatorFactory::new();
    }
}
