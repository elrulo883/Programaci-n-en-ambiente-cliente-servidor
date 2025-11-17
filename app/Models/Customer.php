<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Customer extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'birthdate',
        'balance',
        'metadata',
        'is_active',
    ];

    // Casts automáticos
    protected $casts = [
        'birthdate' => 'date',
        'balance' => 'decimal:2',
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    // Accessor clásico: full_name (se lee como $customer->full_name)
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    // Accessor que calcula la edad
    public function getAgeAttribute(): ?int
    {
        if (!$this->birthdate) return null;
        return Carbon::parse($this->birthdate)->age;
    }

    // Mutator clásico: guarda email en minúsculas
    public function setEmailAttribute($value): void
    {
        $this->attributes['email'] = mb_strtolower($value);
    }

    // Ejemplo: mutator para metadata si le pasamos array|object
    public function setMetadataAttribute($value): void
    {
        $this->attributes['metadata'] = json_encode($value ?: new \stdClass());
    }

    // Si quieres exponer metadata parseada (aunque cast 'array' ya lo hace)
    public function getMetadataAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }
}
