<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Warehouse extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function inventories()
    {
        return $this->hasMany(InventoryProduct::class);
    }

    public function getImageStore($image)
    {
        if (!$image || str_starts_with($image, 'http')) {
            return Storage::disk('public')->url('assets/no-image.png');
        }
        return Storage::disk('public')->url($image);
    }
}