<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LenderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'minimum_loan_amount',
        'maximum_loan_amount',
        'default_interest_rate',
        'minimum_trust_score',
        'total_lent',
        'total_earned',
        'active_loans',
        'completed_loans',
        'total_loans_given',
        'average_rating',
        'total_reviews',
        'is_active',
        'bio',
        'preferred_loan_purposes',
    ];

    protected $casts = [
        'minimum_loan_amount' => 'decimal:2',
        'maximum_loan_amount' => 'decimal:2',
        'default_interest_rate' => 'decimal:2',
        'total_lent' => 'decimal:2',
        'total_earned' => 'decimal:2',
        'average_rating' => 'decimal:2',
        'is_active' => 'boolean',
        'preferred_loan_purposes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSuccessRateAttribute()
    {
        $totalLoans = $this->active_loans + $this->completed_loans;
        if ($totalLoans == 0) return 0;
        return ($this->completed_loans / $totalLoans) * 100;
    }
}
