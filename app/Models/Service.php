<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function images()
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function getImageAttribute($image)
    {
        if (!$image || str_starts_with($image, 'http')) {
            return Storage::url('assets/no-image.png');
        }
        return Storage::url($image);
    }

    public function getImageFileNameAttribute()
    {
        return pathinfo($this->image, PATHINFO_BASENAME);
    }

    public function getShortNameAttribute()
    {
        return Str::limit($this->name, 50, '...');
    }
}