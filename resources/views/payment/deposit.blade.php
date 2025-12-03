<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Funds - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <style>
        :root {
            --primary-color: #059669;
            --secondary-color: #047857;
            --accent-color: #1e40af;
            --text-color: #2d3748;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
            color: var(--text-color);
            line-height: 1.6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        .back-link {
            color: var(--accent-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.3s;
        }
        .back-link:hover {
            color: #3b82f6;
        }
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        .card-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-color);
        }
        .error-message {
            background-color: #fee2e2;
            color: #dc2626;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .success-message {
            background-color: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }
        .amount-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        .amount-option {
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }
        .amount-option:hover {
            border-color: var(--primary-color);
            background-color: #f0fdf4;
        }
        .amount-option.selected {
            border-color: var(--primary-color);
            background-color: #f0fdf4;
            color: var(--primary-color);
        }
        .custom-amount {
            margin: 20px 0;
        }
        .custom-amount input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
        }
        .custom-amount input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            margin: 20px 0;
        }
        .checkbox-container input {
            margin-right: 10px;
            margin-top: 4px;
        }
        .proceed-button {
            width: 100%;
            padding: 16px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .proceed-button:hover:not(:disabled) {
            background-color: var(--secondary-color);
        }
        .proceed-button:disabled {
            background-color: #94a3b8;
            cursor: not-allowed;
        }
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            .card {
                padding: 20px;
            }
            .amount-options {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ route('dashboard') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Back to Dashboard
            </a>
        </div>

        <div class="card">
            <h2 class="card-title">Deposit Funds</h2>
            
            <div id="errorMessage" class="error-message"></div>
            <div id="successMessage" class="success-message"></div>
            
            <div class="amount-options">
                <div class="amount-option" data-amount="100000">MWK 100,000</div>
                <div class="amount-option" data-amount="500000">MWK 500,000</div>
                <div class="amount-option" data-amount="1000000">MWK 1,000,000</div>
                <div class="amount-option" data-amount="5000000">MWK 5,000,000</div>
            </div>
            
            <div class="custom-amount">
                <label for="customAmount">Or enter custom amount:</label>
                <input type="number" id="customAmount" placeholder="Enter amount in MWK">
            </div>
            
            <div class="checkbox-container">
                <input type="checkbox" id="agreement" required>
                <label for="agreement">I understand that this deposit will be added to my lending wallet and can be used to fund loans.</label>
            </div>
            
            <button id="proceedButton" class="proceed-button" disabled>Proceed to Payment</button>
            
            <div id="loading" class="loading">
                <div class="spinner"></div>
                <p>Processing your payment request...</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountOptions = document.querySelectorAll('.amount-option');
            const customAmountInput = document.getElementById('customAmount');
            const agreementCheckbox = document.getElementById('agreement');
            const proceedButton = document.getElementById('proceedButton');
            const errorMessage = document.getElementById('errorMessage');
            const successMessage = document.getElementById('successMessage');
            const loadingElement = document.getElementById('loading');
            
            let selectedAmount = null;
            
            // Handle amount selection
            amountOptions.forEach(option => {
                option.addEventListener('click', function() {
                    amountOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedAmount = parseInt(this.dataset.amount);
                    customAmountInput.value = '';
                    checkProceedButton();
                });
            });
            
            // Handle custom amount input
            customAmountInput.addEventListener('input', function() {
                amountOptions.forEach(opt => opt.classList.remove('selected'));
                if (this.value && !isNaN(this.value) && parseInt(this.value) > 0) {
                    selectedAmount = parseInt(this.value);
                } else {
                    selectedAmount = null;
                }
                checkProceedButton();
            });
            
            // Handle agreement checkbox
            agreementCheckbox.addEventListener('change', checkProceedButton);
            
            // Check if proceed button should be enabled
            function checkProceedButton() {
                proceedButton.disabled = !(selectedAmount && agreementCheckbox.checked);
            }
            
            // Handle proceed button click
            proceedButton.addEventListener('click', async function() {
                if (!selectedAmount || !agreementCheckbox.checked) return;
                
                // Hide messages and show loading
                hideMessages();
                showLoading(true);
                
                try {
                    // Get CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    
                    console.log('Sending deposit request', { amount: selectedAmount });
                    
                    // Send deposit request
                    const response = await fetch("{{ route('payment.init-deposit') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: JSON.stringify({ amount: selectedAmount })
                    });
                    
                    console.log('Response status:', response.status);
                    console.log('Response headers:', [...response.headers.entries()]);
                    
                    console.log('Received response', response);
                    
                    // Get response text to check if it's HTML
                    const text = await response.text();
                    console.log('Response text:', text);
                    
                    // Check if response is empty
                    if (!text) {
                        throw new Error("Server returned an empty response. This might be due to a server error or timeout.");
                    }
                    
                    // Detect HTML responses
                    if (text.trim().startsWith("<!DOCTYPE") || text.trim().startsWith("<html") || text.includes("Whoops")) {
                        console.error('Full HTML response:', text);
                        throw new Error("Server returned HTML instead of JSON. This indicates a server-side error. Check the Laravel logs for details. First 500 chars: " + text.substring(0, 500));
                    }
                    
                    // Parse JSON
                    let data;
                    try {
                        data = JSON.parse(text);
                    } catch (parseError) {
                        throw new Error("Failed to parse server response as JSON. Response: " + text);
                    }
                    console.log('Parsed data', data);
                    
                    if (data.status === 'success' && data.data && data.data.checkout_url) {
                        // Show success message
                        showSuccessMessage('Redirecting to payment gateway...');
                        
                        // Redirect to payment gateway after a short delay
                        setTimeout(() => {
                            window.location.href = data.data.checkout_url;
                        }, 2000);
                    } else if (data.status === 'error') {
                        throw new Error(data.message || 'An error occurred during deposit initialization.');
                    } else {
                        // Handle unexpected response format
                        throw new Error('Unexpected response format from server. Response: ' + JSON.stringify(data));
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showErrorMessage(error.message || 'An error occurred while processing your payment. Please try again.');
                    showLoading(false);
                }
            });
            
            function showErrorMessage(message) {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
                successMessage.style.display = 'none';
            }
            
            function showSuccessMessage(message) {
                successMessage.textContent = message;
                successMessage.style.display = 'block';
                errorMessage.style.display = 'none';
            }
            
            function hideMessages() {
                errorMessage.style.display = 'none';
                successMessage.style.display = 'none';
            }
            
            function showLoading(show) {
                if (show) {
                    loadingElement.style.display = 'block';
                    proceedButton.disabled = true;
                } else {
                    loadingElement.style.display = 'none';
                    checkProceedButton();
                }
            }
        });
    </script>
</body>
</html>