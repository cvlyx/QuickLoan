<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Loan;

class TrustScoreCalculator
{
    /**
     * Calculate trust score for a user (borrower or lender)
     * Score range: 0-100
     */
    public static function calculate(User $user): int
    {
        $score = 50; // Base score

        if ($user->role === 'borrower') {
            $score = self::calculateBorrowerScore($user);
        } elseif ($user->role === 'lender') {
            $score = self::calculateLenderScore($user);
        }

        // Ensure score is between 0 and 100
        return min(100, max(0, $score));
    }

    /**
     * Calculate trust score for borrowers
     */
    private static function calculateBorrowerScore(User $user): int
    {
        $score = 50;

        // Verification bonus
        if ($user->is_verified) {
            $score += 15;
        }

        // Completed loans bonus (5 points each, max 25)
        $completedLoans = $user->loans()->where('status', 'completed')->count();
        $score += min(25, $completedLoans * 5);

        // On-time payment bonus (10 points each, max 30)
        $onTimePayments = $user->loans()
            ->where('status', 'completed')
            ->whereColumn('completed_date', '<=', 'due_date')
            ->count();
        $score += min(30, $onTimePayments * 10);

        // Late payment penalty (5 points each)
        $latePayments = $user->loans()
            ->where('status', 'completed')
            ->whereColumn('completed_date', '>', 'due_date')
            ->count();
        $score -= $latePayments * 5;

        // Defaulted loans penalty (20 points each)
        $defaultedLoans = $user->loans()->where('status', 'defaulted')->count();
        $score -= $defaultedLoans * 20;

        // Active loans (small bonus for being an active borrower)
        $activeLoans = $user->loans()->where('status', 'active')->count();
        $score += min(10, $activeLoans * 2);

        return $score;
    }

    /**
     * Calculate trust score for lenders
     */
    private static function calculateLenderScore(User $user): int
    {
        $score = 50;

        // Verification bonus
        if ($user->is_verified) {
            $score += 15;
        }

        $lenderProfile = $user->lenderProfile;

        if ($lenderProfile) {
            // Total loans given (3 points each, max 30)
            $score += min(30, $lenderProfile->total_loans_given * 3);

            // Successful loans (5 points each, max 25)
            $score += min(25, $lenderProfile->successful_loans * 5);

            // Average rating bonus (max 20 points)
            if ($lenderProfile->average_rating > 0) {
                $score += ($lenderProfile->average_rating / 5) * 20;
            }

            // Active status bonus
            if ($lenderProfile->is_active) {
                $score += 5;
            }
        }

        // Quick approval bonus (responds within 24 hours)
        $quickApprovals = Loan::where('lender_id', $user->id)
            ->where('status', 'active')
            ->whereNotNull('approved_date')
            ->whereRaw('TIMESTAMPDIFF(HOUR, applied_date, approved_date) <= 24')
            ->count();
        $score += min(15, $quickApprovals * 3);

        return $score;
    }

    /**
     * Update user's trust score
     */
    public static function update(User $user): void
    {
        $newScore = self::calculate($user);
        $user->update(['trust_score' => $newScore]);
    }

    /**
     * Get trust score level description
     */
    public static function getLevel(int $score): string
    {
        if ($score >= 90) return 'Excellent';
        if ($score >= 75) return 'Very Good';
        if ($score >= 60) return 'Good';
        if ($score >= 40) return 'Fair';
        return 'Poor';
    }

    /**
     * Get trust score color for UI
     */
    public static function getColor(int $score): string
    {
        if ($score >= 90) return 'green';
        if ($score >= 75) return 'blue';
        if ($score >= 60) return 'yellow';
        if ($score >= 40) return 'orange';
        return 'red';
    }
}
