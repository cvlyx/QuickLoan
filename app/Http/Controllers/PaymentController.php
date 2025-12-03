<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Database\QueryException;

class PaymentController extends Controller
{
    /**
     * Show deposit page for lenders
     */
    public function showDepositPage()
    {
        try {
            $user = Auth::user();
            
            if ($user->role !== 'lender') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only lenders can deposit funds'
                ], 403);
            }

            return view('payment.deposit');
        } catch (\Exception $e) {
            Log::error('Error in showDepositPage: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading the deposit page'
            ], 500);
        }
    }

    /**
     * Show withdrawal page for lenders
     */
    public function showWithdrawPage()
    {
        try {
            $user = Auth::user();
            
            if ($user->role !== 'lender') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only lenders can withdraw funds'
                ], 403);
            }

            return view('payment.withdraw');
        } catch (\Exception $e) {
            Log::error('Error in showWithdrawPage: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading the withdrawal page'
            ], 500);
        }
    }

    /**
     * Process withdrawal request from lenders
     */
    public function processWithdrawal(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }
            
            $user = Auth::user();
            
            // Only lenders can withdraw
            if ($user->role !== 'lender') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only lenders can withdraw funds'
                ], 403);
            }

            // Validate the request
            $request->validate([
                'amount' => 'required|numeric|min:' . config('paychangu.min_withdrawal'),
                'provider' => 'required|string|in:airtel,tnm,bank',
                'recipient_number' => 'required|string',
                'recipient_name' => 'required|string'
            ]);

            $amount = $request->input('amount');
            
            // Check if user has sufficient balance
            if ($user->lender_balance < $amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance for withdrawal'
                ], 400);
            }

            // Calculate fees
            $feePercent = config('paychangu.withdrawal_fee_percent');
            $minFee = config('paychangu.withdrawal_fee_min');
            $fee = max(($amount * $feePercent / 100), $minFee);
            $netAmount = $amount - $fee;

            // Get current balance before transaction
            $balanceBefore = $user->lender_balance;
            $balanceAfter = $balanceBefore - $amount;

            // Create a withdrawal transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'withdrawal',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'fee' => $fee,
                'net_amount' => $netAmount,
                'currency' => config('paychangu.currency'),
                'status' => 'pending',
                'reference' => 'WTH-' . time() . '-' . $user->id . '-' . rand(1000, 9999),
                'description' => 'Withdrawal of ' . config('paychangu.currency') . ' ' . number_format($amount),
                'metadata' => [
                    'provider' => $request->input('provider'),
                    'recipient_number' => $request->input('recipient_number'),
                    'recipient_name' => $request->input('recipient_name')
                ]
            ]);

            // For now, we'll just approve the withdrawal automatically
            // In a real implementation, this would go through an approval process
            $transaction->update(['status' => 'approved']);
            
            // Deduct from user balance
            DB::table('users')->where('id', $user->id)->decrement('lender_balance', $amount);
            
            // Log the withdrawal
            Log::info('Withdrawal processed', [
                'user_id' => $user->id,
                'amount' => $amount,
                'fee' => $fee,
                'net_amount' => $netAmount,
                'transaction_id' => $transaction->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal request submitted successfully',
                'transaction_id' => $transaction->id
            ]);
        } catch (\Exception $e) {
            Log::error('Withdrawal processing error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your withdrawal request. Please try again.'
            ], 500);
        }
    }

    /**
     * Initialize a deposit transaction with PayChangu
     * This method is called when the user clicks the deposit button
     * Using Standard Checkout method as per PayChangu documentation
     */
    public function initDeposit(Request $request)
    {
        try {
            // Log that the method was called
            Log::info('initDeposit method called', ['request_data' => $request->all()]);
            
            // Check if user is authenticated
            if (!Auth::check()) {
                Log::error('User not authenticated in initDeposit');
                return response()->json([
                    'status' => 'error',
                    'message' => 'Authentication required'
                ], 401);
            }
            
            $user = Auth::user();
            
            // Log user info
            Log::info('User info', ['user' => $user]);
            
            // Only lenders can deposit
            if ($user->role !== 'lender') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Only lenders can deposit funds'
                ], 403);
            }

            // Validate the amount
            $validatedData = $request->validate([
                'amount' => 'required|numeric|min:' . config('paychangu.min_deposit'),
            ]);

            $amount = $validatedData['amount'];

            // Get current balance before transaction
            $balanceBefore = $user->lender_balance ?? 0;
            $balanceAfter = $balanceBefore + $amount;

            // Create a transaction record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'currency' => config('paychangu.currency'),
                'status' => 'pending',
                'reference' => 'DEP-' . time() . '-' . $user->id . '-' . rand(1000, 9999),
                'description' => 'Deposit of ' . config('paychangu.currency') . ' ' . number_format($amount)
            ]);

            // Prepare data for PayChangu API (Standard Checkout method)
            $data = [
                'tx_ref' => $transaction->reference,
                'amount' => $amount,
                'currency' => config('paychangu.currency'),
                'callback_url' => config('paychangu.callback_url'),
                'return_url' => config('paychangu.return_url'),
                'email' => $user->email,
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'customization' => [
                    'title' => 'QuickLoan Deposit',
                    'description' => 'Deposit of ' . config('paychangu.currency') . ' ' . number_format($amount) . ' to QuickLoan platform'
                ]
            ];

            // Log the data being sent to PayChangu
            Log::info('Sending data to PayChangu API', ['data' => $data]);
            
            // Call PayChangu API to initiate payment (Standard Checkout method)
            $client = new Client();
            
            $response = $client->post('https://api.paychangu.com/payment', [
                'json' => $data,
                'headers' => [
                    'Authorization' => 'Bearer ' . config('paychangu.secret_key'),
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ]
            ]);

            $responseData = json_decode($response->getBody(), true);
            
            // Log the response from PayChangu
            Log::info('Received response from PayChangu API', ['response' => $responseData]);

            if (isset($responseData['status']) && $responseData['status'] === 'success') {
                // Return the checkout URL to redirect the user
                return response()->json([
                    'status' => 'success',
                    'message' => 'Deposit initialized.',
                    'data' => [
                        'checkout_url' => $responseData['data']['checkout_url'],
                        'transaction_id' => $transaction->id,
                        'amount' => $amount,
                        'tx_ref' => $transaction->reference
                    ]
                ]);
            } else {
                // Mark transaction as failed
                $transaction->update(['status' => 'failed']);
                
                return response()->json([
                    'status' => 'error',
                    'message' => $responseData['message'] ?? 'Failed to initialize payment'
                ], 400);
            }
        } catch (ConnectionException $e) {
            Log::error('PayChangu API Connection Error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to connect to payment processor. Please try again.'
            ], 500);
        } catch (QueryException $e) {
            Log::error('Database Error in initDeposit: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => 'error',
                'message' => 'Database connection error. Please contact support.'
            ], 500);
        } catch (\Exception $e) {
            Log::error('Payment Init Error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while processing your request. Please try again. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process PayChangu payout/withdrawal
     * This method transfers funds from platform to user's mobile money
     */
    public function processPayout($transactionId)
    {
        try {
            $transaction = Transaction::findOrFail($transactionId);
            $user = $transaction->user;

            // Verify this is a withdrawal transaction
            if ($transaction->type !== 'withdrawal') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid transaction type for payout'
                ], 400);
            }

            // Verify transaction status
            if ($transaction->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction is not approved for payout'
                ], 400);
            }

            // Prepare payout data
            $data = [
                'public_key' => config('paychangu.public_key'),
                'tx_ref' => $transaction->reference,
                'amount' => $transaction->amount,
                'currency' => config('paychangu.currency'),
                'email' => $user->email,
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'phone_number' => $user->phone ?? '',
                'redirect_url' => config('paychangu.return_url')
            ];

            // Call PayChangu API to initiate payout
            $client = new Client();
            
            $response = $client->post(config('paychangu.api_url') . '/payout', [
                'json' => $data,
                'headers' => [
                    'Authorization' => 'Bearer ' . config('paychangu.secret_key'),
                    'Content-Type' => 'application/json',
                ]
            ]);

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['success']) && $responseData['success']) {
                // Update transaction status to processing
                $transaction->update(['status' => 'processing']);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Payout initiated successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $responseData['message'] ?? 'Failed to initiate payout'
                ], 400);
            }
        } catch (ConnectionException $e) {
            Log::error('PayChangu Payout Connection Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to payment processor. Please try again.'
            ], 500);
        } catch (\Exception $e) {
            Log::error('Payout Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle PayChangu callback for all payment types
     * This endpoint receives webhook notifications from PayChangu
     */
    public function callback(Request $request)
    {
        // Log detailed information about the incoming request
        Log::info('=== PAYCHANGU CALLBACK RECEIVED ===', [
            'timestamp' => now()->toISOString(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'all_headers' => $request->headers->all(),
            'all_input' => $request->all()
        ]);

        try {
            // Get the transaction reference from the request
            $txRef = $request->input('tx_ref') ?? $request->query('tx_ref');
            
            // If no transaction reference, return a simple success response for health checks
            if (!$txRef) {
                Log::info('Health check or empty callback received');
                return response()->json([
                    'status' => 'success',
                    'message' => 'PayChangu callback endpoint is available'
                ]);
            }

            // Find the transaction
            $transaction = Transaction::where('reference', $txRef)->first();
            
            if (!$transaction) {
                Log::error('Transaction not found for reference: ' . $txRef);
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            // Get the transaction status from the callback
            $status = $request->input('status');
            $chargeResponseCode = $request->input('chargeResponseCode');
            
            Log::info('Processing transaction update', [
                'transaction_id' => $transaction->id,
                'reference' => $txRef,
                'status' => $status,
                'charge_response_code' => $chargeResponseCode
            ]);

            // Update transaction based on status
            if ($status === 'successful' && ($chargeResponseCode === '00' || $chargeResponseCode === '0')) {
                // Payment successful
                $transaction->update([
                    'status' => 'completed',
                    'processed_at' => now()
                ]);
                
                // Update user balance
                DB::table('users')->where('id', $transaction->user_id)->increment('lender_balance', $transaction->amount);
                
                Log::info('Transaction completed successfully', [
                    'transaction_id' => $transaction->id,
                    'user_id' => $transaction->user_id,
                    'amount' => $transaction->amount
                ]);
                
                return response()->json(['message' => 'Transaction completed successfully']);
            } else {
                // Payment failed
                $transaction->update([
                    'status' => 'failed',
                    'processed_at' => now()
                ]);
                
                Log::warning('Transaction failed', [
                    'transaction_id' => $transaction->id,
                    'status' => $status,
                    'charge_response_code' => $chargeResponseCode
                ]);
                
                return response()->json(['message' => 'Transaction failed']);
            }
        } catch (\Exception $e) {
            Log::error('Callback processing error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Handle PayChangu return URL
     * This is where users are redirected after payment
     */
    public function returnHandler(Request $request)
    {
        try {
            $txRef = $request->input('tx_ref');
            $status = $request->input('status');
            
            if (!$txRef) {
                return redirect()->route('lender.dashboard')->with('error', 'Invalid transaction reference');
            }
            
            $transaction = Transaction::where('reference', $txRef)->first();
            
            if (!$transaction) {
                return redirect()->route('lender.dashboard')->with('error', 'Transaction not found');
            }
            
            // Handle based on status
            if ($status === 'successful') {
                // For successful payments, we should verify with the API
                try {
                    // Verify transaction status with PayChangu API
                    $client = new Client();
                    $response = $client->get('https://api.paychangu.com/transaction/' . $txRef, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . config('paychangu.secret_key'),
                            'Accept' => 'application/json',
                        ]
                    ]);
                    
                    $responseData = json_decode($response->getBody(), true);
                    
                    if (isset($responseData['status']) && $responseData['status'] === 'success') {
                        // Update transaction if it's confirmed successful
                        if ($transaction->status !== 'completed') {
                            $transaction->update([
                                'status' => 'completed',
                                'processed_at' => now()
                            ]);
                            
                            // Update user balance
                            DB::table('users')->where('id', $transaction->user_id)->increment('lender_balance', $transaction->amount);
                            
                            return redirect()->route('lender.dashboard')->with('success', 'Payment completed successfully!');
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Transaction verification error: ' . $e->getMessage());
                }
                
                return redirect()->route('lender.dashboard')->with('success', 'Payment completed successfully!');
            } elseif ($status === 'failed') {
                return redirect()->route('payment.deposit')->with('error', 'Payment failed. Please try again.');
            } else {
                return redirect()->route('lender.dashboard')->with('info', 'Payment is being processed.');
            }
        } catch (\Exception $e) {
            Log::error('Return handler error: ' . $e->getMessage());
            return redirect()->route('lender.dashboard')->with('error', 'An error occurred while processing your payment.');
        }
    }
}