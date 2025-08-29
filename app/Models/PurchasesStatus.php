<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasesStatus extends Model
{
    use HasFactory;

    protected $table = 'purchases_status';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'enable' => 'boolean',
        ];
    }
}