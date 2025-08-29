<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'cost' => 'decimal:2',
            'retail' => 'decimal:2',
            'wholesale' => 'decimal:2',
            'sales_limit_web' => 'integer',
            'order_by' => 'integer',
        ];
    }

    public function questions()
    {
        return $this->hasMany(ProductQuestions::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inventoryProduct()
    {
        return $this->hasMany(InventoryProduct::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function images()
    {
        return $this->hasMany(ImagesProduct::class);
    }

    public function getImageAttribute($image)
    {
        if (!$image || str_starts_with($image, 'http')) {
            return Storage::disk('public')->url('assets/no-image.png');
        }
        return Storage::disk('public')->url($image);
    }

    public function getShortNameAttribute()
    {
        return Str::limit($this->name, 50, '...');
    }

    public function scopeEstatus($query, $filtro_status)
    {
        if ($filtro_status == 'activos') {
            return $query->where('status', 0);
        } elseif ($filtro_status == 'bajas') {
            return $query->where('status', 1);
        }
    }

    public function scopeBuscartexto($query, $buscar, $criterio)
    {
        if ($buscar != '') {
            return $query->where($criterio, 'like', '%' . $buscar . '%');
        }
    }
}