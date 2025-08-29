<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebContentAboutUs extends Model
{
    use HasFactory;
    
    protected $table = 'web_content_about_us';
    protected $guarded = [];
    
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
