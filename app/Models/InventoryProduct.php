<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryProduct extends Model
{
    use HasFactory;

    protected $table = 'inventories';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'exhibition' => 'integer',
            'defective' => 'integer',
            'lost' => 'integer',
            'sale' => 'integer',
            'total' => 'integer',
            'warehouse_id' => 'integer',
            'purchase_order_id' => 'integer',
        ];
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }
}