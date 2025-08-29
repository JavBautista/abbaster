<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewWeb extends Model
{
    use HasFactory;
    
    protected $table = 'views_web';
    protected $guarded = [];
}
