<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $loans = $user->loans()
            ->with('lender')
            ->latest()
            ->get();

        $loanStats = [
            'active_loans' => $loans->where('status', 'active')->count(),
            'total_borrowed' => $loans->sum('amount'),
            'total_repaid' => $loans->sum('amount_paid'),
            'pending_amount' => $loans->where('status', 'active')->sum('total_repayment'),
        ];

        $availableLenders = User::where('role', 'lender')
            ->with('lenderProfile')
            ->whereHas('lenderProfile', fn ($query) => $query->where('is_active', true))
            ->select('id', 'name', 'trust_score', 'is_verified')
            ->get()
            ->map(fn ($lender) => [
                'id' => $lender->id,
                'name' => $lender->name,
                'trust_score' => $lender->trust_score,
                'is_verified' => $lender->is_verified,
                'min_amount' => optional($lender->lenderProfile)->minimum_loan_amount,
                'max_amount' => optional($lender->lenderProfile)->maximum_loan_amount,
                'default_interest_rate' => optional($lender->lenderProfile)->default_interest_rate,
                'funded_loans' => optional($lender->lenderProfile)->funded_loans,
            ]);

        $monthlyBorrowed = $loans->groupBy(function ($loan) {
            return optional($loan->applied_date)->format('M Y') ?? 'Unknown';
        })->map(function ($items) {
            return (float) $items->sum('amount');
        });

        $initialData = [
            'balance' => (float) $user->balance,
            'trustScore' => $user->trust_score ?? 0,
            'rewardsPoints' => $user->rewards_points ?? 0,
            'notifications' => [],
            'stats' => $loanStats,
            'loans' => $loans->map(function ($loan) {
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
            })->values(),
            'analytics' => [
                'on_time_payments' => $user->successful_repayments ?? 0,
                'credit_utilization' => $loans->sum('total_repayment') > 0
                    ? round(($loans->where('status', 'active')->sum('amount') / $loans->sum('total_repayment')) * 100, 2)
                    : 0,
                'account_age' => $user->created_at ? $user->created_at->diffInDays(now()) : 0,
                'loan_diversity' => $loans->groupBy('status')->count(),
                'monthly_borrowed_labels' => $monthlyBorrowed->keys()->values(),
                'monthly_borrowed_data' => $monthlyBorrowed->values(),
            ],
            'lenders' => $availableLenders,
        ];

        return view('borrower.dashboard', [
            'loanStats' => $loanStats,
            'initialData' => $initialData,
        ]);
    }

    public function browseLenders(Request $request)
    {
        $query = User::where('role', 'lender')
            ->where('is_verified', true)
            ->with('lenderProfile')
            ->whereHas('lenderProfile', function ($q) {
                $q->where('is_active', true);
            });

        // Apply filters
        if ($request->has('min_amount')) {
            $query->whereHas('lenderProfile', function ($q) use ($request) {
                $q->where('maximum_loan_amount', '>=', $request->min_amount);
            });
        }

        if ($request->has('max_interest')) {
            $query->whereHas('lenderProfile', function ($q) use ($request) {
                $q->where('default_interest_rate', '<=', $request->max_interest);
            });
        }

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'interest_low':
                    $query->join('lender_profiles', 'users.id', '=', 'lender_profiles.user_id')
                          ->orderBy('lender_profiles.default_interest_rate', 'asc')
                          ->select('users.*');
                    break;
                case 'rating_high':
                    $query->join('lender_profiles', 'users.id', '=', 'lender_profiles.user_id')
                          ->orderBy('lender_profiles.average_rating', 'desc')
                          ->select('users.*');
                    break;
                case 'trust_high':
                    $query->orderBy('trust_score', 'desc');
                    break;
            }
        }

        $lenders = $query->paginate(12);

        if ($request->expectsJson()) {
            return response()->json($lenders);
        }

        return view('borrower.browse-lenders', compact('lenders'));
    }

    public function applyLoan(Request $request)
    {
        $request->validate([
            'lender_id' => 'nullable|exists:users,id',
            'amount' => 'required|numeric|min:175000|max:8750000',
            'purpose' => 'required|string|max:255',
            'repayment_period_months' => 'required|integer|min:1|max:24',
        ]);

        $user = Auth::user();
        $amount = $request->amount;
        $interestRate = 8.5; // Default rate

        // If lender is specified, use their rate
        if ($request->lender_id) {
            $lender = User::findOrFail($request->lender_id);
            $interestRate = $lender->lenderProfile->default_interest_rate ?? 8.5;
        }

        // Calculate total repayment
        $interest = ($amount * $interestRate / 100);
        $totalRepayment = $amount + $interest + 26250; // Adding processing fee

        $loan = Loan::create([
            'borrower_id' => $user->id,
            'lender_id' => $request->lender_id,
            'amount' => $amount,
            'interest_rate' => $interestRate,
            'total_repayment' => $totalRepayment,
            'purpose' => $request->purpose,
            'repayment_period_months' => $request->repayment_period_months,
            'status' => $request->lender_id ? 'pending' : 'pending',
            'applied_date' => now(),
        ]);

        // Create notification for borrower
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Loan Application Submitted',
            'message' => 'Your loan application for MWK ' . number_format($amount, 2) . ' has been submitted successfully.',
            'type' => 'success',
            'icon' => 'fa-check-circle'
        ]);

        // Create notification for lender if specified
        if ($request->lender_id) {
            Notification::create([
                'user_id' => $lender->id,
                'title' => 'New Loan Request',
                'message' => 'You have received a new loan request from ' . $user->name . ' for MWK ' . number_format($amount, 2) . '.',
                'type' => 'info',
                'icon' => 'fa-hand-holding-usd'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Loan application submitted successfully!',
            'loan' => $loan,
        ]);
    }

    public function myLoans()
    {
        $user = Auth::user();
        
        $loans = $user->loans()
            ->with('lender')
            ->latest()
            ->get();

        $stats = [
            'active_loans' => $loans->where('status', 'active')->count(),
            'total_borrowed' => $loans->whereIn('status', ['active', 'completed'])->sum('amount'),
            'total_repaid' => $loans->sum('amount_paid'),
            'pending_amount' => $loans->where('status', 'active')->sum('total_repayment'),
        ];

        return view('borrower.my-loans', compact('loans', 'stats'));
    }

    public function makeRepayment(Request $request, $loanId)
    {
        $loan = Loan::findOrFail($loanId);
        $user = Auth::user();

        if ($loan->status !== 'active') {
            return back()->with('error', 'Loan is not active');
        }

        if ($loan->borrower_id !== $user->id) {
            return back()->with('error', 'Unauthorized access');
        }

        // Check if user has sufficient balance
        if ($user->balance < $loan->total_repayment) {
            return back()->with('error', 'Insufficient balance for repayment');
        }

        // Instead of direct transfer, initiate PayChangu payment for loan repayment
        $tx_ref = 'REPAY-' . time() . '-' . $loan->id;
        
        // Update loan with transaction reference
        $loan->update([
            'transaction_ref' => $tx_ref,
        ]);

        // Redirect to PayChangu payment page
        return redirect()->away($this->generateRepaymentRedirectUrl($loan, $user));
    }

    private function generateRepaymentRedirectUrl($loan, $borrower)
    {
        $lender = $loan->lender;
        
        $data = [
            'public_key' => config('paychangu.public_key'),
            'tx_ref' => $loan->transaction_ref,
            'amount' => $loan->total_repayment,
            'currency' => config('paychangu.currency'),
            'callback_url' => config('paychangu.callback_url'),
            'return_url' => route('borrower.my-loans'),
            'customer' => [
                'email' => $lender->email,
                'first_name' => explode(' ', $lender->name)[0],
                'last_name' => explode(' ', $lender->name)[1] ?? '',
                'phone' => $lender->phone ?? '',
            ],
            'customization' => [
                'title' => 'QuickLoan Repayment',
                'description' => 'Loan repayment for ' . $loan->purpose,
            ],
            'meta' => [
                'user_id' => $lender->id,
                'type' => 'repayment',
                'loan_id' => $loan->id,
                'borrower_id' => $borrower->id,
            ]
        ];

        // Create a temporary form to submit to PayChangu
        $form = '<form id="paychangu-form" method="POST" action="https://checkout.paychangu.com/">';
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $subKey => $subValue) {
                    if (is_array($subValue)) {
                        foreach ($subValue as $subSubKey => $subSubValue) {
                            $form .= '<input type="hidden" name="' . $key . '[' . $subKey . '][' . $subSubKey . ']" value="' . $subSubValue . '" />';
                        }
                    } else {
                        $form .= '<input type="hidden" name="' . $key . '[' . $subKey . ']" value="' . $subValue . '" />';
                    }
                }
            } else {
                $form .= '<input type="hidden" name="' . $key . '" value="' . $value . '" />';
            }
        }
        $form .= '<input type="hidden" name="_token" value="' . csrf_token() . '" />';
        $form .= '</form>';
        $form .= '<script>document.getElementById("paychangu-form").submit();</script>';

        // Return a view that contains this form
        return 'data:text/html;charset=utf-8,' . urlencode($form);
    }
}
