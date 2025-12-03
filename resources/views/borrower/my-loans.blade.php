<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Loans - QuickLoan</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('borrower.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h1 class="text-2xl font-bold text-gray-900">My Loans</h1>
                    </div>
                    <a href="{{ route('borrower.dashboard') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </header>

        <!-- Stats Overview -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Active Loans</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['active_loans'] }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-file-invoice-dollar text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Borrowed</p>
                            <p class="text-2xl font-bold text-gray-900">MWK {{ number_format($stats['total_borrowed'], 0) }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Total Repaid</p>
                            <p class="text-2xl font-bold text-gray-900">MWK {{ number_format($stats['total_repaid'], 0) }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600">Pending Amount</p>
                            <p class="text-2xl font-bold text-gray-900">MWK {{ number_format($stats['pending_amount'], 0) }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loans List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Loan History</h2>
                </div>
                
                <div class="divide-y divide-gray-200">
                    @forelse($loans as $loan)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $loan->purpose }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            @if($loan->status === 'active') bg-green-100 text-green-800
                                            @elseif($loan->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($loan->status === 'completed') bg-blue-100 text-blue-800
                                            @elseif($loan->status === 'rejected') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($loan->status) }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-3">
                                        <div>
                                            <p class="text-sm text-gray-600">Amount</p>
                                            <p class="font-semibold text-gray-900">MWK {{ number_format($loan->amount, 0) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Interest Rate</p>
                                            <p class="font-semibold text-gray-900">{{ $loan->interest_rate }}%</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Total Repayment</p>
                                            <p class="font-semibold text-gray-900">MWK {{ number_format($loan->total_repayment, 0) }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Period</p>
                                            <p class="font-semibold text-gray-900">{{ $loan->repayment_period_months }} months</p>
                                        </div>
                                    </div>

                                    @if($loan->lender)
                                        <div class="flex items-center space-x-2 mb-2">
                                            <i class="fas fa-user-tie text-gray-400"></i>
                                            <p class="text-sm text-gray-600">Lender: <span class="font-medium text-gray-900">{{ $loan->lender->name }}</span></p>
                                        </div>
                                    @endif

                                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-calendar"></i>
                                            <span>Applied: {{ $loan->applied_date ? $loan->applied_date->format('M j, Y') : 'N/A' }}</span>
                                        </div>
                                        @if($loan->due_date)
                                            <div class="flex items-center space-x-1">
                                                <i class="fas fa-calendar-check"></i>
                                                <span>Due: {{ $loan->due_date->format('M j, Y') }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($loan->status === 'active')
                                    <div class="ml-4">
                                        <form action="{{ route('borrower.loans.repay', $loan->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                                <i class="fas fa-money-bill-wave mr-2"></i>Make Payment
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                                <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">No loans yet</h3>
                            <p class="text-gray-600 mb-4">You haven't applied for any loans.</p>
                            <a href="{{ route('borrower.dashboard') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 inline-block">
                                <i class="fas fa-plus mr-2"></i>Apply for a Loan
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</body>
</html>
