<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppController extends Controller
{
    public function index()
    {
        return view('app');
    }

    public function getUserData()
    {
        $user = Auth::user();
        
        // Get user loans
        $loans = $user->loans()
            ->with('lender')
            ->latest()
            ->get()
            ->map(function ($loan) {
                return [
                    'id' => $loan->id,
                    'amount' => (float) $loan->amount,
                    'purpose' => $loan->purpose,
                    'status' => ucfirst($loan->status),
                    'applied_date' => optional($loan->applied_date)->format('M j, Y'),
                    'due_date' => optional($loan->due_date)->format('M j, Y'),
                    'due_days' => optional($loan->due_date)
                        ? now()->diffInDays($loan->due_date, false)
                        : null,
                    'repayment_amount' => (float) $loan->total_repayment,
                    'completed_date' => optional($loan->completed_date)->format('M j, Y'),
                ];
            })->values();
            
        // Get unread notifications
        $notifications = $user->notifications()
            ->unread()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'time' => $notification->created_at->diffForHumans()
                ];
            })->values();
        
        return response()->json([
            'success' => true,
            'data' => [
                'balance' => (float) $user->balance,
                'trustScore' => $user->trust_score ?? 0,
                'rewardsPoints' => $user->rewards_points ?? 0,
                'onTimePayments' => $user->successful_repayments ?? 0,
                'loans' => $loans,
                'notifications' => $notifications
            ]
        ]);
    }

    public function submitLoan(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:175000|max:8750000',
            'purpose' => 'required|string',
            'repayment_period' => 'required|string'
        ]);

        // Simulate loan processing
        $status = rand(1, 10) > 3 ? 'Pending' : 'Rejected';

        $loan = [
            'id' => time(),
            'amount' => $request->amount,
            'purpose' => $request->purpose,
            'status' => $status,
            'applied_date' => now()->format('M j, Y'),
            'due_date' => now()->addMonths(explode(' ', $request->repayment_period)[0])->format('M j, Y'),
            'due_days' => explode(' ', $request->repayment_period)[0] * 30,
            'repayment_amount' => ($request->amount * 1.085) + 26250,
            'completed_date' => null
        ];

        return response()->json([
            'success' => true,
            'loan' => $loan,
            'message' => 'Loan application submitted successfully!'
        ]);
    }

    public function makeRepayment(Request $request)
    {
        $request->validate([
            'loan_id' => 'required'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully!'
        ]);
    }

    // These methods are no longer needed as we're using real data from the database
    // private function getUserLoans() { ... }
    // private function getNotifications() { ... }
}