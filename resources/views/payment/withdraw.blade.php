<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Funds - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --primary-color: #059669;
            --secondary-color: #047857;
            --accent-color: #1e40af;
            --text-color: #2d3748;
            --error-color: #dc2626;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #f4f4f4;
            color: var(--text-color);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        .payment-container {
            max-width: 600px;
            margin: 3rem auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .payment-title {
            text-align: center;
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        .balance-card {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
        .balance-amount {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }
        .balance-label {
            font-size: 1rem;
            opacity: 0.9;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .form-select, .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
        }
        .form-select:focus, .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .amount-section {
            margin-bottom: 2rem;
        }
        .custom-amount {
            margin-top: 1rem;
        }
        .custom-amount label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .custom-amount input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
        }
        .custom-amount input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .fee-info {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            font-size: 0.9rem;
        }
        .fee-info p {
            margin: 0.25rem 0;
        }
        .terms {
            margin-top: 1.5rem;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        .terms label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .pay-btn {
            display: block;
            width: 100%;
            background: var(--primary-color);
            color: white;
            text-align: center;
            padding: 1rem;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }
        .pay-btn:hover:not(.disabled) {
            background: var(--secondary-color);
            transform: scale(1.02);
        }
        .pay-btn.disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .note {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: #555;
            text-align: center;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .error-message {
            color: var(--error-color);
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <a href="{{ route('lender.dashboard') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        
        <h1 class="payment-title">Withdraw Funds</h1>
        
        <div class="balance-card">
            <div class="balance-label">Available Balance</div>
            <div class="balance-amount">MWK {{ number_format(Auth::user()->lender_balance, 0) }}</div>
            <div class="balance-label">Lending Wallet</div>
        </div>
        
        <form id="withdrawalForm">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Withdrawal Method</label>
                <select class="form-select" id="provider">
                    <option value="">Select withdrawal method</option>
                    <option value="airtel">Airtel Money</option>
                    <option value="tnm">TNM Mpamba</option>
                    <option value="bank">Bank Transfer</option>
                </select>
                <div id="providerError" class="error-message" style="display: none;"></div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Recipient Phone Number</label>
                <input type="text" class="form-input" id="recipientNumber" placeholder="Enter phone number">
                <div id="recipientNumberError" class="error-message" style="display: none;"></div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Recipient Name</label>
                <input type="text" class="form-input" id="recipientName" placeholder="Enter recipient name">
                <div id="recipientNameError" class="error-message" style="display: none;"></div>
            </div>
            
            <div class="amount-section">
                <div class="custom-amount">
                    <label for="amount">Amount to Withdraw (MWK)</label>
                    <input type="number" id="amount" placeholder="Enter amount" min="{{ config('paychangu.min_withdrawal') }}" step="1000">
                    <div id="amountError" class="error-message" style="display: none;"></div>
                </div>
            </div>
            
            <div class="fee-info">
                <p><strong>Withdrawal Fees:</strong></p>
                <p>2.5% of amount (minimum MWK 500)</p>
                <p id="feeAmount">Fee will be calculated after entering amount</p>
            </div>
            
            <div class="terms">
                <label>
                    <input type="checkbox" id="agreeTerms" />
                    I understand that this withdrawal will deduct funds from my lending wallet and may take 1-3 business days to process.
                </label>
                <button class="pay-btn disabled" id="withdrawBtn" disabled type="button">
                    <i class="fas fa-money-bill-transfer"></i> Request Withdrawal
                </button>
                <p class="note">Your withdrawal will be reviewed and processed by our team.</p>
            </div>
        </form>
    </div>

    <script>
        // Form validation and submission
        let selectedAmount = 0;
        const withdrawBtn = document.getElementById('withdrawBtn');
        const agreeTerms = document.getElementById('agreeTerms');
        const amountInput = document.getElementById('amount');
        const providerSelect = document.getElementById('provider');
        const recipientNumberInput = document.getElementById('recipientNumber');
        const recipientNameInput = document.getElementById('recipientName');
        
        // Handle amount input
        amountInput.addEventListener('input', function() {
            selectedAmount = parseFloat(amountInput.value) || 0;
            updateFeeDisplay();
            updateWithdrawButton();
        });
        
        // Handle provider selection
        providerSelect.addEventListener('change', updateWithdrawButton);
        
        // Handle recipient inputs
        recipientNumberInput.addEventListener('input', updateWithdrawButton);
        recipientNameInput.addEventListener('input', updateWithdrawButton);
        
        // Handle terms checkbox
        agreeTerms.addEventListener('change', updateWithdrawButton);
        
        function updateFeeDisplay() {
            if (selectedAmount > 0) {
                const feePercent = 2.5;
                const minFee = 500;
                const fee = Math.max(selectedAmount * (feePercent / 100), minFee);
                const netAmount = selectedAmount - fee;
                
                document.getElementById('feeAmount').textContent = 
                    `Fee: MWK ${fee.toLocaleString()} | You receive: MWK ${netAmount.toLocaleString()}`;
            } else {
                document.getElementById('feeAmount').textContent = 'Fee will be calculated after entering amount';
            }
        }
        
        function updateWithdrawButton() {
            const isValid = selectedAmount >= {{ config('paychangu.min_withdrawal') }} && 
                           agreeTerms.checked && 
                           providerSelect.value && 
                           recipientNumberInput.value && 
                           recipientNameInput.value;
                           
            withdrawBtn.disabled = !isValid;
            withdrawBtn.classList.toggle('disabled', !isValid);
        }
        
        withdrawBtn.addEventListener('click', submitWithdrawal);
        
        function submitWithdrawal() {
            // Reset errors
            document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
            
            // Validate inputs
            let hasError = false;
            
            if (!providerSelect.value) {
                document.getElementById('providerError').textContent = 'Please select a withdrawal method';
                document.getElementById('providerError').style.display = 'block';
                hasError = true;
            }
            
            if (!recipientNumberInput.value) {
                document.getElementById('recipientNumberError').textContent = 'Please enter recipient phone number';
                document.getElementById('recipientNumberError').style.display = 'block';
                hasError = true;
            }
            
            if (!recipientNameInput.value) {
                document.getElementById('recipientNameError').textContent = 'Please enter recipient name';
                document.getElementById('recipientNameError').style.display = 'block';
                hasError = true;
            }
            
            if (selectedAmount < {{ config('paychangu.min_withdrawal') }}) {
                document.getElementById('amountError').textContent = 'Minimum withdrawal amount is MWK {{ number_format(config('paychangu.min_withdrawal')) }}';
                document.getElementById('amountError').style.display = 'block';
                hasError = true;
            }
            
            if (selectedAmount > {{ Auth::user()->lender_balance }}) {
                document.getElementById('amountError').textContent = 'Insufficient balance for withdrawal';
                document.getElementById('amountError').style.display = 'block';
                hasError = true;
            }
            
            if (hasError) return;
            
            // Disable button and show loading
            withdrawBtn.disabled = true;
            withdrawBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            // Submit withdrawal request
            $.ajax({
                url: '{{ route('payment.withdraw') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    amount: selectedAmount,
                    provider: providerSelect.value,
                    recipient_number: recipientNumberInput.value,
                    recipient_name: recipientNameInput.value
                },
                success: function(response) {
                    if (response.success) {
                        alert('Withdrawal request submitted successfully! It will be processed shortly.');
                        window.location.href = '{{ route('lender.dashboard') }}';
                    } else {
                        alert('Error: ' + response.message);
                        withdrawBtn.disabled = false;
                        withdrawBtn.innerHTML = '<i class="fas fa-money-bill-transfer"></i> Request Withdrawal';
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    alert('Error: ' + errorMessage);
                    withdrawBtn.disabled = false;
                    withdrawBtn.innerHTML = '<i class="fas fa-money-bill-transfer"></i> Request Withdrawal';
                }
            });
        }
    </script>
</body>
</html>