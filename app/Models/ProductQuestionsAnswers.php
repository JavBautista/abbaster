<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductQuestionsAnswers extends Model
{
    use HasFactory;

    protected $table = 'product_questions_answers';
    protected $guarded = [];

    public function question()
    {
        return $this->belongsTo(ProductQuestions::class, 'product_questions_id');
    }
}