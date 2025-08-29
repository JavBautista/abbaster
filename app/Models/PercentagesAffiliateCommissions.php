<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PercentagesAffiliateCommissions extends Model
{
    use HasFactory;

    protected $table = 'percentages_affiliate_commissions';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'minimum_range' => 'integer',
            'middle_range' => 'integer',
            'maximum_range' => 'integer',
        ];
    }
}