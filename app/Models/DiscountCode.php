<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
            'type_code' => 'integer',
            'discount' => 'decimal:2',
            'number_uses' => 'integer',
            'limit_uses' => 'integer',
            'start_date' => 'datetime',
            'finish_date' => 'datetime',
            'seller_id' => 'integer',
        ];
    }

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}