<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Transaction;
use App\Models\LenderProfile;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LenderController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        if (!$user->isLender()) {
            abort(403, 'Access denied. Lender account required.');
        }

        $lenderProfile = $user->lenderProfile ?? $this->createLenderProfile($user);
        
        // Get pending loan requests - loans that haven't been assigned to any lender yet
        $pendingRequests = Loan::whereNull('lender_id')
            ->where('status', 'pending')
            ->with('borrower')
            ->latest()
            ->get();
        
        $stats = [
            'total_lent' => $lenderProfile->total_lent,
            'total_earned' => $lenderProfile->total_earned,
            'active_loans' => $lenderProfile->active_loans,
            'available_balance' => $user->lender_balance,
            'pending_returns' => $user->lendedLoans()->where('status', 'active')->sum('total_repayment'),
            'pending_requests_count' => $pendingRequests->count(),
        ];

        $recentLoans = $user->lendedLoans()
            ->with('borrower')
            ->latest()
            ->take(10)
            ->get();

        return view('lender.dashboard', compact('stats', 'recentLoans', 'lenderProfile', 'pendingRequests'));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100000',
            'payment_method' => 'required|in:bank_transfer,mobile_money',
        ]);

        $user = Auth::user();
        $amount = $request->amount;

        DB::transaction(function () use ($user, $amount, $request) {
            // Update lender balance
            $balanceBefore = $user->lender_balance;
            $user->increment('lender_balance', $amount);
            $user->refresh();

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->lender_balance,
                'status' => 'completed',
                'description' => 'Deposit via ' . $request->payment_method,
                'metadata' => [
                    'payment_method' => $request->payment_method,
                ],
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Deposit successful!',
            'new_balance' => $user->lender_balance,
        ]);
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50000',
            'withdrawal_method' => 'required|in:bank_transfer,mobile_money',
            'account_details' => 'required|string',
        ]);

        $user = Auth::user();
        $amount = $request->amount;

        if ($user->lender_balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance',
            ], 400);
        }

        DB::transaction(function () use ($user, $amount, $request) {
            // Update lender balance
            $balanceBefore = $user->lender_balance;
            $user->decrement('lender_balance', $amount);
            $user->refresh();

            // Create transaction record
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->lender_balance,
                'status' => 'pending',
                'description' => 'Withdrawal via ' . $request->withdrawal_method,
                'metadata' => [
                    'withdrawal_method' => $request->withdrawal_method,
                    'account_details' => $request->account_details,
                ],
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal request submitted!',
            'new_balance' => $user->lender_balance,
        ]);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'minimum_loan_amount' => 'required|numeric|min:100000',
            'maximum_loan_amount' => 'required|numeric|min:100000',
            'default_interest_rate' => 'required|numeric|min:1|max:50',
            'minimum_trust_score' => 'required|integer|min:0|max:100',
            'bio' => 'nullable|string|max:500',
            'is_active' => 'sometimes|boolean',
        ]);

        $user = Auth::user();
        $lenderProfile = $user->lenderProfile ?? $this->createLenderProfile($user);
        
        // Check if trying to activate package without sufficient balance
        if ($request->has('is_active') && $request->is_active == true) {
            if ($user->lender_balance <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must deposit funds before activating your loan package. Please deposit money first.',
                ], 400);
            }
            
            // Also check if they have enough to fund minimum loan amount
            if ($user->lender_balance < $request->minimum_loan_amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance. Your balance (MWK ' . number_format($user->lender_balance) . ') is less than your minimum loan amount (MWK ' . number_format($request->minimum_loan_amount) . '). Please deposit more funds or reduce your minimum loan amount.',
                ], 400);
            }
        }

        $lenderProfile->update([
            'minimum_loan_amount' => $request->minimum_loan_amount,
            'maximum_loan_amount' => $request->maximum_loan_amount,
            'default_interest_rate' => $request->default_interest_rate,
            'minimum_trust_score' => $request->minimum_trust_score,
            'bio' => $request->bio,
            'is_active' => $request->is_active ?? $lenderProfile->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Loan package updated successfully!',
            'profile' => $lenderProfile,
        ]);
    }

    public function approveLoan(Request $request, $loanId)
    {
        $loan = Loan::findOrFail($loanId);
        $user = Auth::user();

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending approval');
        }

        if ($user->lender_balance < $loan->amount) {
            return back()->with('error', 'Insufficient balance to fund this loan');
        }

        // Instead of direct transfer, initiate PayChangu payment for loan disbursement
        $tx_ref = 'LOAN-' . time() . '-' . $loan->id;
        
        // Update loan status to processing and store transaction reference
        $loan->update([
            'lender_id' => $user->id,
            'status' => 'processing',
            'approved_date' => now(),
            'due_date' => now()->addMonths($loan->repayment_period_months),
            'transaction_ref' => $tx_ref,
        ]);

        // Create notification for borrower
        Notification::create([
            'user_id' => $loan->borrower_id,
            'title' => 'Loan Approved',
            'message' => 'Your loan request for MWK ' . number_format($loan->amount, 2) . ' has been approved by ' . $user->name . '.',
            'type' => 'success',
            'icon' => 'fa-check-circle'
        ]);

        // Create notification for lender
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Loan Approved',
            'message' => 'You have approved a loan of MWK ' . number_format($loan->amount, 2) . ' to ' . $loan->borrower->name . '.',
            'type' => 'success',
            'icon' => 'fa-check-circle'
        ]);

        // Redirect to PayChangu payment page
        return redirect()->away($this->generatePayChanguRedirectUrl($loan, $user));
    }

    private function generatePayChanguRedirectUrl($loan, $lender)
    {
        $borrower = $loan->borrower;
        
        $data = [
            'public_key' => config('paychangu.public_key'),
            'tx_ref' => $loan->transaction_ref,
            'amount' => $loan->amount,
            'currency' => config('paychangu.currency'),
            'callback_url' => config('paychangu.callback_url'),
            'return_url' => route('lender.dashboard'),
            'customer' => [
                'email' => $borrower->email,
                'first_name' => explode(' ', $borrower->name)[0],
                'last_name' => explode(' ', $borrower->name)[1] ?? '',
                'phone' => $borrower->phone ?? '',
            ],
            'customization' => [
                'title' => 'QuickLoan Disbursement',
                'description' => 'Loan disbursement for ' . $loan->purpose,
            ],
            'meta' => [
                'user_id' => $borrower->id,
                'type' => 'loan_disbursement',
                'loan_id' => $loan->id,
                'lender_id' => $lender->id,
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

    public function rejectLoan(Request $request, $loanId)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $loan = Loan::findOrFail($loanId);
        $user = Auth::user();

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Loan is not pending approval');
        }

        $loan->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason ?? 'Rejected by lender',
        ]);

        // Create notification for borrower
        Notification::create([
            'user_id' => $loan->borrower_id,
            'title' => 'Loan Rejected',
            'message' => 'Your loan request for MWK ' . number_format($loan->amount, 2) . ' has been rejected by ' . $user->name . '. Reason: ' . ($request->reason ?? 'No reason provided'),
            'type' => 'warning',
            'icon' => 'fa-exclamation-triangle'
        ]);

        // Create notification for lender
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Loan Rejected',
            'message' => 'You have rejected a loan request of MWK ' . number_format($loan->amount, 2) . ' from ' . $loan->borrower->name . '.',
            'type' => 'info',
            'icon' => 'fa-info-circle'
        ]);

        return back()->with('success', 'Loan request rejected');
    }

    private function createLenderProfile($user)
    {
        return LenderProfile::create([
            'user_id' => $user->id,
        ]);
    }
}
