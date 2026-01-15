<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courier extends Model
{
    /** @use HasFactory<\Database\Factories\CourierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'level',
        'vehicle_type',
        'vehicle_plate',
        'is_active',
        'registered_at',
    ];

    protected $casts = [
        'level' => 'integer',
        'is_active' => 'boolean',
        'registered_at' => 'datetime',
    ];

    public function scopeByLevels($query, array $levels)
    {
        return $query->whereIn('level', $levels);
    }

    public function scopeSearch($query, string $search)
    {
        $keywords = preg_split('/[\s+]+/', trim($search));

        foreach ($keywords as $keyword) {
            $query->where('name', 'ILIKE', '%' . $keyword . '%');
        }

        return $query;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
