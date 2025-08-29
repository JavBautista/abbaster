<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Shop extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'whatsapp' => 'boolean',
        ];
    }

    public function shipping()
    {
        return $this->hasOne(Shipping::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function proveedores()
    {
        return $this->hasMany(Proveedor::class);
    }

    public function getImageStore($promotional_banner_image)
    {
        if (!$promotional_banner_image || str_starts_with($promotional_banner_image, 'http')) {
            return Storage::disk('public')->url('assets/no-image.png');
        }
        return Storage::disk('public')->url($promotional_banner_image);
    }

    public function getLogoStore($logo)
    {
        if (!$logo || str_starts_with($logo, 'http')) {
            return Storage::disk('public')->url('assets/no-image.png');
        }
        return Storage::disk('public')->url($logo);
    }
}