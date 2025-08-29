<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductQuestions extends Model
{
    use HasFactory;

    protected $table = 'product_questions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }

    public function answers()
    {
        return $this->hasMany(ProductQuestionsAnswers::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}