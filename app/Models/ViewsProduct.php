<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewsProduct extends Model
{
    use HasFactory;
    
    protected $table = 'views_products';
    protected $guarded = [];
}
