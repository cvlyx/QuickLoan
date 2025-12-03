<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_id',
        'lender_id',
        'amount',
        'interest_rate',
        'total_repayment',
        'amount_paid',
        'purpose',
        'repayment_period_months',
        'status',
        'applied_date',
        'approved_date',
        'due_date',
        'completed_date',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'total_repayment' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'applied_date' => 'date',
        'approved_date' => 'date',
        'due_date' => 'date',
        'completed_date' => 'date',
    ];

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function lender()
    {
        return $this->belongsTo(User::class, 'lender_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getRemainingAmountAttribute()
    {
        return $this->total_repayment - $this->amount_paid;
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->total_repayment == 0) return 0;
        return ($this->amount_paid / $this->total_repayment) * 100;
    }

    // Calculate total interest on the loan
    public function getTotalInterestAttribute()
    {
        return $this->amount * ($this->interest_rate / 100);
    }

    // Calculate platform fee (15% of interest)
    public function getPlatformFeeAttribute()
    {
        return $this->total_interest * 0.15;
    }

    // Calculate lender earnings (85% of interest)
    public function getLenderEarningsAttribute()
    {
        return $this->total_interest * 0.85;
    }

    // Calculate lender's total return (principal + 85% interest)
    public function getLenderTotalReturnAttribute()
    {
        return $this->amount + $this->lender_earnings;
    }
}
