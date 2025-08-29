<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerNotification extends Model
{
    use HasFactory;

    protected $table = 'customers_notifications';
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}