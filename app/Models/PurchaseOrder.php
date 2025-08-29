<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'precio_dolar' => 'decimal:2',
            'monto_total' => 'decimal:2',
            'fecha_entrega_estimada' => 'date',
            'fecha_entrega_real' => 'date',
        ];
    }

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class);
    }
}