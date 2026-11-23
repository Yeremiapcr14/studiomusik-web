<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Studio extends Model
{
    // 'equipment' ditambahkan ke daftar kolom yang boleh diisi
    protected $fillable = [
        'name', 'slug', 'type', 'badge', 'description',
        'capacity', 'facilities', 'equipment', 'price_per_hour', 'image', 'is_active',
    ];

    // Kolom JSON otomatis jadi array PHP
    protected $casts = [
        'facilities' => 'array',
        'equipment'  => 'array',
        'is_active'  => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
