<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;
use App\Models\Transaction;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Access denied. Admin privileges required.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_borrowers' => User::where('role', 'borrower')->count(),
            'total_lenders' => User::where('role', 'lender')->count(),
            'verified_users' => User::where('is_verified', true)->count(),
            'total_loans' => Loan::count(),
            'active_loans' => Loan::where('status', 'active')->count(),
            'pending_loans' => Loan::where('status', 'pending')->count(),
            'total_disbursed' => Loan::whereIn('status', ['active', 'completed'])->sum('amount'),
            'total_repaid' => Loan::sum('amount_paid'),
            'pending_verifications' => Verification::where('status', 'pending')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentLoans = Loan::with(['borrower', 'lender'])->latest()->take(10)->get();
        $pendingVerifications = Verification::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentLoans', 'pendingVerifications'));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('verified')) {
            $query->where('is_verified', $request->verified);
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function loans(Request $request)
    {
        $query = Loan::with(['borrower', 'lender']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->whereHas('borrower', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $loans = $query->latest()->paginate(20);

        return view('admin.loans', compact('loans'));
    }

    public function verifications()
    {
        $verifications = Verification::where('status', 'pending')
            ->with('user')
            ->latest()
            ->paginate(20);

        return view('admin.verifications', compact('verifications'));
    }

    public function approveVerification($id)
    {
        $verification = Verification::findOrFail($id);
        
        DB::transaction(function () use ($verification) {
            $verification->update([
                'status' => 'approved',
                'verified_at' => now(),
                'verified_by' => Auth::id(),
            ]);

            // Check if all verifications are approved
            $pendingVerifications = $verification->user->verifications()
                ->where('status', 'pending')
                ->count();

            if ($pendingVerifications === 0) {
                $verification->user->update([
                    'is_verified' => true,
                    'verified_at' => now(),
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Verification approved successfully!',
        ]);
    }

    public function rejectVerification(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $verification = Verification::findOrFail($id);
        
        $verification->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
            'verified_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Verification rejected.',
        ]);
    }

    public function updateUserStatus(Request $request, $id)
    {
        $request->validate([
            'is_verified' => 'boolean',
            'trust_score' => 'integer|min:0|max:100',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->only(['is_verified', 'trust_score']));

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully!',
        ]);
    }

    public function suspendUser($id)
    {
        $user = User::findOrFail($id);
        
        // In a real app, you'd have a 'suspended' field
        $user->update(['is_verified' => false]);

        return response()->json([
            'success' => true,
            'message' => 'User suspended successfully!',
        ]);
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with('user');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->paginate(20);

        return view('admin.transactions', compact('transactions'));
    }

    public function analytics()
    {
        $monthlyLoans = Loan::selectRaw('MONTH(created_at) as month, COUNT(*) as count, SUM(amount) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        $loansByStatus = Loan::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        $topBorrowers = User::where('role', 'borrower')
            ->withCount('loans')
            ->orderBy('loans_count', 'desc')
            ->take(10)
            ->get();

        $topLenders = User::where('role', 'lender')
            ->withCount('lendedLoans')
            ->orderBy('lended_loans_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.analytics', compact('monthlyLoans', 'loansByStatus', 'topBorrowers', 'topLenders'));
    }
}
