<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cake extends Model
{
    
    protected $fillable = [

        'name',
        'description',
        'price',
        'image_path',
        'is_available'

    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'price' => 'decimal:2'
        ];
    }

    public function isAvailable(): bool
    {
        return (bool) $this->is_available;
    } 

    public function markAsAvailable(): void
    {
        $this->update([
            'is_available' => true,
        ]);
    }

    public function markAsUnavailable(): void
    {
        $this->update([
            'is_available' => false,
        ]);
    }

}
