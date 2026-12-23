<?php

declare(strict_types=1);

namespace Moe\Shipping\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $courier_id
 * @property int $zone_id
 * @property string $rate
 * @property string|null $estimated_delivery
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class CourierZoneRate extends Model
{
    protected $table = 'shipping_courier_zone_rates';

    protected $fillable = [
        'courier_id',
        'zone_id',
        'rate',
        'estimated_delivery',
        'is_active',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->table = config('shipping.tables.courier_zone_rates', 'shipping_courier_zone_rates');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
}
