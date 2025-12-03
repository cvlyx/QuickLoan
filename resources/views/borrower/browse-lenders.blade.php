@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hand-holding-usd text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">QuickLoan</h1>
                        <p class="text-xs text-gray-500">Borrower Portal</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('borrower.my-loans') }}" class="text-sm text-gray-700 hover:text-green-600">
                        <i class="fas fa-file-invoice mr-1"></i>My Loans
                    </a>
                    <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition-colors">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-8 px-4" x-data="{ 
        sortBy: 'interest_low',
        minAmount: '',
        maxInterest: '',
        showFilters: false
    }">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Browse Lenders</h1>
                <p class="text-gray-600">Find the perfect lender for your needs</p>
            </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Sort By -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                        <select x-model="sortBy" @change="window.location.href = '{{ route('borrower.browse-lenders') }}?sort_by=' + sortBy"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="interest_low">Lowest Interest Rate</option>
                            <option value="rating_high">Highest Rating</option>
                            <option value="trust_high">Highest Trust Score</option>
                        </select>
                    </div>

                    <!-- Min Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Amount</label>
                        <input type="number" x-model="minAmount" placeholder="MWK 175,000"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>

                    <!-- Max Interest -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Interest Rate</label>
                        <input type="number" x-model="maxInterest" placeholder="15%"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    </div>
                </div>

                <button @click="window.location.href = '{{ route('borrower.browse-lenders') }}?min_amount=' + minAmount + '&max_interest=' + maxInterest + '&sort_by=' + sortBy"
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    Apply Filters
                </button>
            </div>
        </div>

        <!-- Lenders Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($lenders as $lender)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all p-6 border border-gray-200">
                    <!-- Lender Header -->
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($lender->name, 0, 2)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900">{{ $lender->name }}</h3>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                                    <span>{{ number_format($lender->lenderProfile->average_rating ?? 0, 1) }}</span>
                                    <span class="mx-1">•</span>
                                    <span>{{ $lender->lenderProfile->total_reviews ?? 0 }} reviews</span>
                                </div>
                            </div>
                        </div>
                        @if($lender->is_verified)
                            <span class="px-2 py-1 bg-green-100 text-green-600 rounded-full text-xs font-semibold">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        @endif
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-xs text-gray-600 mb-1">Interest Rate</div>
                            <div class="text-lg font-bold text-green-600">{{ $lender->lenderProfile->default_interest_rate ?? 8.5 }}%</div>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-3">
                            <div class="text-xs text-gray-600 mb-1">Trust Score</div>
                            <div class="text-lg font-bold text-blue-600">{{ $lender->trust_score }}/100</div>
                        </div>
                    </div>

                    <!-- Loan Range -->
                    <div class="mb-4">
                        <div class="text-xs text-gray-600 mb-1">Loan Range</div>
                        <div class="text-sm font-semibold text-gray-900">
                            MWK {{ number_format($lender->lenderProfile->minimum_loan_amount ?? 175000) }} - 
                            MWK {{ number_format($lender->lenderProfile->maximum_loan_amount ?? 8750000) }}
                        </div>
                    </div>

                    <!-- Bio -->
                    @if($lender->lenderProfile->bio)
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $lender->lenderProfile->bio }}</p>
                    @endif

                    <!-- Stats Row -->
                    <div class="flex items-center justify-between text-xs text-gray-600 mb-4 pb-4 border-b">
                        <div>
                            <i class="fas fa-chart-line mr-1"></i>
                            {{ $lender->lenderProfile->completed_loans ?? 0 }} loans completed
                        </div>
                        <div>
                            <i class="fas fa-clock mr-1"></i>
                            {{ $lender->lenderProfile->active_loans ?? 0 }} active
                        </div>
                    </div>

                    <!-- Action Button -->
                    <button onclick="applyWithLender({{ $lender->id }}, '{{ $lender->name }}')"
                            class="w-full py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-colors">
                        Apply for Loan
                    </button>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">No lenders found matching your criteria</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $lenders->links() }}
        </div>
        </div>
    </div>
</div>

<!-- Apply Loan Modal -->
<div id="applyLoanModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6" @click.stop>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-900">Apply for Loan</h3>
            <button onclick="closeApplyModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form id="applyLoanForm" onsubmit="submitLoanApplication(event)">
            @csrf
            <input type="hidden" id="lender_id" name="lender_id">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Applying to</label>
                <div class="px-4 py-2 bg-gray-50 rounded-lg">
                    <span id="lender_name" class="font-semibold text-gray-900"></span>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Loan Amount (MWK)</label>
                <input type="number" name="amount" required min="175000" max="8750000"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       placeholder="1,000,000">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Purpose</label>
                <select name="purpose" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="Emergency expenses">Emergency expenses</option>
                    <option value="Home improvement">Home improvement</option>
                    <option value="Education">Education</option>
                    <option value="Medical bills">Medical bills</option>
                    <option value="Business">Business</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Repayment Period</label>
                <select name="repayment_period_months" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="3">3 months</option>
                    <option value="6">6 months</option>
                    <option value="12">12 months</option>
                    <option value="18">18 months</option>
                    <option value="24">24 months</option>
                </select>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-colors">
                Submit Application
            </button>
        </form>
    </div>
</div>

<script>
function applyWithLender(lenderId, lenderName) {
    document.getElementById('lender_id').value = lenderId;
    document.getElementById('lender_name').textContent = lenderName;
    document.getElementById('applyLoanModal').classList.remove('hidden');
}

function closeApplyModal() {
    document.getElementById('applyLoanModal').classList.add('hidden');
}

async function submitLoanApplication(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('{{ route('borrower.apply-loan') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Loan application submitted successfully!');
            closeApplyModal();
            window.location.href = '{{ route('borrower.my-loans') }}';
        } else {
            alert('Error: ' + result.message);
        }
    } catch (error) {
        alert('An error occurred. Please try again.');
    }
}
</script>
@endsection
