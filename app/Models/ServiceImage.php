<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ServiceImage extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getStoreImage($image)
    {
        if (!$image || str_starts_with($image, 'http')) {
            return Storage::disk('public')->url('assets/no-image.png');
        }
        return Storage::disk('public')->url($image);
    }
}