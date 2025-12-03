<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KYCController;
use App\Http\Controllers\LenderController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'lender') {
        return redirect()->route('lender.dashboard');
    } else {
        return redirect()->route('borrower.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Payment Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Deposit routes
    Route::get('/payment/deposit', [PaymentController::class, 'showDepositPage'])->name('payment.deposit');
    Route::post('/payment/init-deposit', [PaymentController::class, 'initDeposit'])->name('payment.init-deposit');
    
    // Withdrawal routes
    Route::get('/payment/withdraw', [PaymentController::class, 'showWithdrawPage'])->name('payment.withdraw');
    Route::post('/payment/withdraw', [PaymentController::class, 'processWithdrawal'])->name('payment.process-withdrawal');
    
    // Payout route
    Route::post('/payment/payout/{transactionId}', [PaymentController::class, 'processPayout'])->name('payment.payout');
    
    // Return URL route
    Route::get('/payment/return', [PaymentController::class, 'returnHandler'])->name('payment.return');
});

// Test route for payment initialization (without authentication for testing)
Route::post('/test/payment/init-deposit', [PaymentController::class, 'initDeposit'])->name('test.payment.init-deposit');

// Test route to simulate AJAX request with proper authentication
Route::post('/test/ajax-init-deposit', function(Request $request) {
    // Log the incoming request
    \Illuminate\Support\Facades\Log::info('AJAX initDeposit test called', ['request' => $request->all()]);
    
    // Check if user is authenticated
    if (!auth()->check()) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not authenticated'
        ], 401);
    }
    
    // Get the authenticated user
    $user = auth()->user();
    
    // Log user info
    \Illuminate\Support\Facades\Log::info('Authenticated user', ['user' => $user]);
    
    // Create a new request with the amount data
    $newRequest = Request::create('/payment/init-deposit', 'POST', [
        'amount' => $request->input('amount', 100000)
    ]);
    
    // Call the actual initDeposit method
    $paymentController = new \App\Http\Controllers\PaymentController();
    return $paymentController->initDeposit($newRequest);
})->middleware(['auth', 'verified']);

// Test route to check if user is authenticated
Route::get('/test/auth-check', function() {
    if (auth()->check()) {
        return response()->json([
            'authenticated' => true,
            'user' => auth()->user()
        ]);
    } else {
        return response()->json([
            'authenticated' => false,
            'message' => 'User not authenticated'
        ]);
    }
})->middleware(['auth', 'verified']);

// Test route to check if user is authenticated and can access deposit page
Route::get('/test/deposit-auth-check', function() {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'lender') {
            return response()->json([
                'authenticated' => true,
                'can_deposit' => true,
                'user' => $user
            ]);
        } else {
            return response()->json([
                'authenticated' => true,
                'can_deposit' => false,
                'message' => 'User is not a lender'
            ]);
        }
    } else {
        return response()->json([
            'authenticated' => false,
            'message' => 'User not authenticated'
        ]);
    }
})->middleware(['auth', 'verified']);

// Temporary test route to check if endpoint is accessible
Route::get('/test/payment-check', function() {
    return response()->json(['status' => 'ok', 'message' => 'Payment endpoint is accessible']);
});

// Test database connection
Route::get('/test/db-check', function() {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        return response()->json(['status' => 'success', 'message' => 'Database connection successful']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()], 500);
    }
});

// Debug route to test initDeposit with a mock user
Route::post('/debug/init-deposit', function(Request $request) {
    // Log the incoming request
    \Illuminate\Support\Facades\Log::info('Debug initDeposit called', ['request' => $request->all()]);
    
    // Get the first lender user for testing
    $user = \App\Models\User::where('role', 'lender')->first();
    
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'No lender user found for testing'], 404);
    }
    
    // Log in the user manually for this request
    Auth::login($user);
    
    // Create a new request with the amount data
    $newRequest = Request::create('/payment/init-deposit', 'POST', [
        'amount' => $request->input('amount', 100000)
    ]);
    
    // Call the actual initDeposit method
    $paymentController = new \App\Http\Controllers\PaymentController();
    return $paymentController->initDeposit($newRequest);
})->withoutMiddleware(['auth', 'verified']);

// PayChangu callback routes - Both GET and POST are needed
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback.get');

// Additional root-level callback handlers for debugging
// Note: These have been commented out to avoid conflicts with the landing route
// Route::post('/', function (Request $request) {
//     // Log the incoming request for debugging
//     \Illuminate\Support\Facades\Log::info('Root callback received', $request->all());
//     
//     // Forward the request to the proper callback handler
//     $paymentController = new \App\Http\Controllers\PaymentController();
//     return $paymentController->callback($request);
// })->name('payment.callback.root')->withoutMiddleware(['auth', 'verified']);

// Route::get('/', function (Request $request) {
//     // Log the incoming request for debugging
//     \Illuminate\Support\Facades\Log::info('Root GET callback received', $request->all());
//     
//     // Forward the request to the proper callback handler
//     $paymentController = new \App\Http\Controllers\PaymentController();
//     return $paymentController->callback($request);
// })->name('payment.callback.root.get')->withoutMiddleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Notification routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    
    // KYC routes
    Route::get('/kyc/verify', [KYCController::class, 'showVerificationForm'])->name('kyc.verify');
    Route::post('/kyc/submit', [KYCController::class, 'submitVerification'])->name('kyc.submit');
    Route::get('/kyc/skip', [KYCController::class, 'skipVerification'])->name('kyc.skip');
    
    // Lender routes
    Route::get('/lender/dashboard', [LenderController::class, 'dashboard'])->name('lender.dashboard');
    Route::post('/lender/profile/update', [LenderController::class, 'updateProfile'])->name('lender.profile.update');
    Route::post('/lender/deposit', [LenderController::class, 'deposit'])->name('lender.deposit');
    Route::post('/lender/withdraw', [LenderController::class, 'withdraw'])->name('lender.withdraw');
    
    // Borrower routes
    Route::get('/borrower/dashboard', [BorrowerController::class, 'dashboard'])->name('borrower.dashboard');
    Route::post('/borrower/apply-loan', [BorrowerController::class, 'applyLoan'])->name('borrower.apply-loan');
    Route::get('/borrower/my-loans', [BorrowerController::class, 'myLoans'])->name('borrower.my-loans');
    Route::post('/borrower/loans/{loan}/repay', [BorrowerController::class, 'repayLoan'])->name('borrower.repay-loan');
    
    // Lender loan management
    Route::post('/lender/loans/{loan}/approve', [LenderController::class, 'approveLoan'])->name('lender.loans.approve');
    Route::post('/lender/loans/{loan}/reject', [LenderController::class, 'rejectLoan'])->name('lender.loans.reject');
    
    // Browse lenders
    Route::get('/borrower/browse-lenders', [BorrowerController::class, 'browseLenders'])->name('borrower.browse-lenders');
});

Route::middleware(['auth', 'admin'])->group(function () {
    // Admin routes
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/analytics', [AdminController::class, 'analytics'])->name('admin.analytics');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/loans', [AdminController::class, 'loans'])->name('admin.loans');
    Route::get('/admin/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
    Route::get('/admin/verifications', [AdminController::class, 'verifications'])->name('admin.verifications');
    
    Route::post('/admin/users/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{id}/suspend', [AdminController::class, 'suspendUser'])->name('admin.users.suspend');
    Route::post('/admin/verifications/{id}/approve', [AdminController::class, 'approveVerification'])->name('admin.verifications.approve');
    Route::post('/admin/verifications/{id}/reject', [AdminController::class, 'rejectVerification'])->name('admin.verifications.reject');
});

// Public API routes
Route::post('/api/submit-loan', [AppController::class, 'submitLoan']);
Route::post('/api/make-repayment', [AppController::class, 'makeRepayment']);
Route::get('/api/user-data', [AppController::class, 'getUserData']);
Route::get('/api/user', function (Request $request) {
    return $request->user();
});

// Test login route
Route::get('/test-login/{token}', function ($token) {
    // Find user by token
    $user = \App\Models\User::where('test_token', $token)->first();
    
    if ($user) {
        Auth::login($user);
        return redirect()->route('dashboard');
    }
    
    return redirect()->route('login')->with('error', 'Invalid test token');
})->name('test.login');

require __DIR__.'/auth.php';