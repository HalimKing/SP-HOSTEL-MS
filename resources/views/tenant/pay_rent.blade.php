<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Rent - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .payment-step {
            transition: all 0.3s ease;
        }
        .payment-step.active {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .payment-method {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .payment-method:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }
        .payment-method.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .loading-spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navigation Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <button onclick="goBack()" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </button>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">H</span>
                        </div>
                        <h1 class="text-xl font-semibold text-gray-900">Pay Rent</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Secure Payment</span>
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Payment Summary Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Payment Summary</h2>
                    <p class="text-gray-600 mt-1">Room B-405 • The Grand Residence</p>
                    <p class="text-sm text-gray-500 mt-2">Due Date: <span class="font-medium text-gray-700" id="due-date">August 1, 2024</span></p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Amount Due</p>
                        <p class="text-3xl font-bold text-gray-900" id="amount-due">$550.00</p>
                        <p class="text-xs text-gray-500 mt-1">Monthly Rent</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Payment Form -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Payment Method Selection -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Select Payment Method</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="payment-method border-2 border-gray-200 rounded-lg p-4" onclick="selectPaymentMethod('card')" id="card-method">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Credit/Debit Card</h4>
                                    <p class="text-sm text-gray-500">Visa, MasterCard, Amex</p>
                                </div>
                            </div>
                        </div>
                        <div class="payment-method border-2 border-gray-200 rounded-lg p-4" onclick="selectPaymentMethod('bank')" id="bank-method">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">Bank Transfer</h4>
                                    <p class="text-sm text-gray-500">Direct bank payment</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Payment Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" id="card-form" style="display: none;">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Card Information</h3>
                    <form id="payment-form" class="space-y-4">
                        <div>
                            <label for="card-number" class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                            <input type="text" id="card-number" placeholder="1234 5678 9012 3456" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" maxlength="19">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="expiry" class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                                <input type="text" id="expiry" placeholder="MM/YY" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" maxlength="5">
                            </div>
                            <div>
                                <label for="cvv" class="block text-sm font-medium text-gray-700 mb-2">CVV</label>
                                <input type="text" id="cvv" placeholder="123" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" maxlength="4">
                            </div>
                        </div>
                        <div>
                            <label for="cardholder-name" class="block text-sm font-medium text-gray-700 mb-2">Cardholder Name</label>
                            <input type="text" id="cardholder-name" placeholder="Jane Doe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </form>
                </div>

                <!-- Bank Transfer Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" id="bank-form" style="display: none;">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Bank Transfer Details</h3>
                    <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Bank Name:</span>
                            <span class="text-sm text-gray-900">Grand Bank International</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Account Number:</span>
                            <span class="text-sm text-gray-900">1234567890</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Routing Number:</span>
                            <span class="text-sm text-gray-900">987654321</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-600">Reference:</span>
                            <span class="text-sm text-gray-900 font-mono">RENT-B405-AUG2024</span>
                        </div>
                    </div>
                    <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <span class="font-medium">Important:</span> Please include the reference number when making the transfer. 
                            Processing may take 1-3 business days.
                        </p>
                    </div>
                </div>

                <!-- Payment Button -->
                <div class="flex justify-end">
                    <button onclick="processPayment()" id="pay-button" class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 flex items-center space-x-2" disabled>
                        <span id="pay-button-text">Select Payment Method</span>
                        <svg class="w-5 h-5 loading-spinner hidden" id="loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Payment Security -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Security</h3>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">256-bit SSL encryption</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">PCI DSS compliant</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">Secure payment processing</span>
                        </div>
                    </div>
                </div>

                <!-- Payment History -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Payments</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <div>
                                <p class="text-sm font-medium text-gray-900">July 2024</p>
                                <p class="text-xs text-gray-500">Paid on Jul 1</p>
                            </div>
                            <span class="text-sm font-medium text-green-600">$550.00</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <div>
                                <p class="text-sm font-medium text-gray-900">June 2024</p>
                                <p class="text-xs text-gray-500">Paid on Jun 1</p>
                            </div>
                            <span class="text-sm font-medium text-green-600">$550.00</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <div>
                                <p class="text-sm font-medium text-gray-900">May 2024</p>
                                <p class="text-xs text-gray-500">Paid on May 1</p>
                            </div>
                            <span class="text-sm font-medium text-green-600">$550.00</span>
                        </div>
                    </div>
                </div>

                <!-- Support -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Need Help?</h3>
                    <p class="text-sm text-blue-800 mb-4">Having trouble with your payment? Our support team is here to help.</p>
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Contact Support
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Success Modal -->
    <div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 shadow-xl">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Payment Successful!</h3>
                <p class="text-gray-600 mb-6">Your rent payment of $550.00 has been processed successfully. A confirmation email has been sent to your registered email address.</p>
                <button onclick="goToDashboard()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    Return to Dashboard
                </button>
            </div>
        </div>
    </div>

    <script>
        let selectedPaymentMethod = null;

        function goBack() {
            // In a real app, this would navigate to the previous page
            window.history.back();
        }

        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            
            // Reset all payment methods
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Hide all forms
            document.getElementById('card-form').style.display = 'none';
            document.getElementById('bank-form').style.display = 'none';
            
            // Select the chosen method
            document.getElementById(method + '-method').classList.add('selected');
            
            // Show the appropriate form
            document.getElementById(method + '-form').style.display = 'block';
            
            // Update button
            const payButton = document.getElementById('pay-button');
            const buttonText = document.getElementById('pay-button-text');
            
            if (method === 'card') {
                buttonText.textContent = 'Pay $550.00';
                payButton.disabled = false;
                payButton.classList.remove('disabled:bg-gray-400');
            } else if (method === 'bank') {
                buttonText.textContent = 'Confirm Transfer Details';
                payButton.disabled = false;
                payButton.classList.remove('disabled:bg-gray-400');
            }
        }

        function processPayment() {
            if (!selectedPaymentMethod) return;
            
            const payButton = document.getElementById('pay-button');
            const buttonText = document.getElementById('pay-button-text');
            const loadingIcon = document.getElementById('loading-icon');
            
            // Show loading state
            payButton.disabled = true;
            buttonText.textContent = 'Processing...';
            loadingIcon.classList.remove('hidden');
            
            // Simulate payment processing
            setTimeout(() => {
                // Hide loading state
                loadingIcon.classList.add('hidden');
                
                if (selectedPaymentMethod === 'card') {
                    // Show success modal for card payments
                    document.getElementById('success-modal').classList.remove('hidden');
                    document.getElementById('success-modal').classList.add('flex');
                } else if (selectedPaymentMethod === 'bank') {
                    // For bank transfer, show confirmation
                    buttonText.textContent = 'Transfer Details Confirmed';
                    setTimeout(() => {
                        alert('Bank transfer details confirmed. Please complete the transfer using the provided details. Your payment will be confirmed once the transfer is received.');
                    }, 500);
                }
            }, 2000);
        }

        function goToDashboard() {
            // In a real app, this would navigate to the dashboard
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
            alert('Returning to dashboard...');
        }

        // Format card number input
        document.getElementById('card-number')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formattedValue = value.replace(/(.{4})/g, '$1 ').trim();
            if (formattedValue.length > 19) formattedValue = formattedValue.substr(0, 19);
            e.target.value = formattedValue;
        });

        // Format expiry date input
        document.getElementById('expiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Format CVV input
        document.getElementById('cvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set due date
            const today = new Date();
            const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);
            document.getElementById('due-date').textContent = nextMonth.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
        });
    </script>

</body>
</html>