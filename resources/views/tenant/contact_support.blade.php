<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .support-option {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .support-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .faq-item {
            transition: all 0.3s ease;
        }
        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .faq-content.open {
            max-height: 200px;
        }
        .status-indicator {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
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
                        <h1 class="text-xl font-semibold text-gray-900">Contact Support</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full status-indicator"></div>
                        <span class="text-sm text-gray-600">Support Available</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">How can we help you today?</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Our support team is here to assist you with any questions or issues you may have. 
                Choose the best way to reach us below.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            
            <!-- Contact Options -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Support Options Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Live Chat -->
                    <div class="support-option bg-white rounded-lg shadow-sm border border-gray-200 p-6" onclick="startLiveChat()">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Live Chat</h3>
                                <div class="flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <span class="text-sm text-green-600 font-medium">Available Now</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">Get instant help from our support team. Average response time: 2 minutes.</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Available 24/7
                        </div>
                    </div>

                    <!-- Phone Support -->
                    <div class="support-option bg-white rounded-lg shadow-sm border border-gray-200 p-6" onclick="callSupport()">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Phone Support</h3>
                                <span class="text-blue-600 font-medium">+1 (555) 123-4567</span>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">Speak directly with our support specialists for personalized assistance.</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Mon-Fri 8AM-8PM EST
                        </div>
                    </div>

                    <!-- Email Support -->
                    <div class="support-option bg-white rounded-lg shadow-sm border border-gray-200 p-6" onclick="openEmailForm()">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Email Support</h3>
                                <span class="text-sm text-gray-600">support@hostelmanagement.com</span>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">Send us a detailed message and we'll get back to you within 24 hours.</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Response within 24 hours
                        </div>
                    </div>

                    <!-- Knowledge Base -->
                    <div class="support-option bg-white rounded-lg shadow-sm border border-gray-200 p-6" onclick="openKnowledgeBase()">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Knowledge Base</h3>
                                <span class="text-sm text-gray-600">Self-service articles</span>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-4">Browse our comprehensive guides and tutorials for quick answers.</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Instant access
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" id="email-form" style="display: none;">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Send us a message</h3>
                    <form id="contact-form" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="first-name" class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" id="first-name" value="Jane" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            <div>
                                <label for="last-name" class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" id="last-name" value="Doe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" value="jane.doe@example.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="room-number" class="block text-sm font-medium text-gray-700 mb-2">Room Number</label>
                            <input type="text" id="room-number" value="B-405" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Issue Category</label>
                            <select id="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">Select a category</option>
                                <option value="payment">Payment Issues</option>
                                <option value="maintenance">Maintenance Request</option>
                                <option value="account">Account Issues</option>
                                <option value="noise">Noise Complaint</option>
                                <option value="security">Security Concern</option>
                                <option value="amenities">Amenities</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority Level</label>
                            <select id="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="low">Low - General inquiry</option>
                                <option value="medium">Medium - Non-urgent issue</option>
                                <option value="high">High - Needs attention soon</option>
                                <option value="urgent">Urgent - Immediate assistance needed</option>
                            </select>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                            <textarea id="message" rows="4" placeholder="Please describe your issue or question in detail..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="urgent-checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <label for="urgent-checkbox" class="text-sm text-gray-700">This is an emergency requiring immediate attention</label>
                        </div>
                        <div class="flex justify-end space-x-4">
                            <button type="button" onclick="cancelEmailForm()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                                Cancel
                            </button>
                            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Support Hours -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Support Hours</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">Live Chat</span>
                            <span class="text-sm text-green-600 font-medium">24/7</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">Phone Support</span>
                            <span class="text-sm text-gray-600">8AM-8PM EST</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">Email Support</span>
                            <span class="text-sm text-gray-600">Within 24hrs</span>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-red-900">Emergency</h3>
                    </div>
                    <p class="text-sm text-red-800 mb-4">
                        For urgent issues like fire, medical emergencies, or security threats, call emergency services first, then contact us.
                    </p>
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Emergency Hotline: 911
                    </button>
                    <p class="text-xs text-red-700 mt-2 text-center">
                        After-hours emergency: +1 (555) 999-0000
                    </p>
                </div>

                <!-- Recent Tickets -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Recent Tickets</h3>
                    <div class="space-y-3">
                        <div class="border-l-4 border-green-400 pl-4 py-2">
                            <p class="text-sm font-medium text-gray-900">Maintenance Request #1234</p>
                            <p class="text-xs text-gray-500">Resolved - 2 days ago</p>
                        </div>
                        <div class="border-l-4 border-blue-400 pl-4 py-2">
                            <p class="text-sm font-medium text-gray-900">Account Query #1235</p>
                            <p class="text-xs text-gray-500">In Progress - 1 day ago</p>
                        </div>
                    </div>
                    <button class="w-full mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View All Tickets
                    </button>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8">
            <h3 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Frequently Asked Questions</h3>
            <div class="max-w-3xl mx-auto space-y-4">
                <div class="faq-item border-b border-gray-200 pb-4">
                    <button class="w-full text-left flex justify-between items-center py-2" onclick="toggleFaq(0)">
                        <span class="font-medium text-gray-900">How do I pay my rent online?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-arrow-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content faq-content-0 pt-2">
                        <p class="text-gray-600">You can pay your rent through the tenant portal by clicking the "Pay Rent" button on your dashboard. We accept credit cards, debit cards, and bank transfers. All payments are processed securely.</p>
                    </div>
                </div>
                <div class="faq-item border-b border-gray-200 pb-4">
                    <button class="w-full text-left flex justify-between items-center py-2" onclick="toggleFaq(1)">
                        <span class="font-medium text-gray-900">What should I do if I have a maintenance issue?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-arrow-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content faq-content-1 pt-2">
                        <p class="text-gray-600">You can report maintenance issues through the "Report Issue" button on your dashboard or by contacting our support team. For urgent issues, please call our emergency hotline.</p>
                    </div>
                </div>
                <div class="faq-item border-b border-gray-200 pb-4">
                    <button class="w-full text-left flex justify-between items-center py-2" onclick="toggleFaq(2)">
                        <span class="font-medium text-gray-900">How can I update my contact information?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-arrow-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content faq-content-2 pt-2">
                        <p class="text-gray-600">You can update your contact information by clicking on "My Profile" in the tenant dashboard or by contacting our support team with your updated details.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="w-full text-left flex justify-between items-center py-2" onclick="toggleFaq(3)">
                        <span class="font-medium text-gray-900">What are the hostel rules and policies?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform faq-arrow-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content faq-content-3 pt-2">
                        <p class="text-gray-600">You can find our complete rules and policies in the knowledge base or by requesting a copy from our support team. Key policies include quiet hours, guest policies, and common area usage guidelines.</p>
                    </div>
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
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Message Sent Successfully!</h3>
                <p class="text-gray-600 mb-6">Thank you for contacting us. We've received your message and will respond within 24 hours. A confirmation email has been sent to your registered email address.</p>
                <button onclick="closeSuccessModal()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    Continue
                </button>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        function startLiveChat() {
            // In a real app, this would open a chat widget
            alert('Starting live chat...\n\nConnecting you with a support agent. Please wait a moment.');
        }

        function callSupport() {
            // In a real app, this might open a dialer or show more phone options
            if (confirm('Would you like to call our support line at +1 (555) 123-4567?')) {
                window.location.href = 'tel:+15551234567';
            }
        }

        function openEmailForm() {
            document.getElementById('email-form').style.display = 'block';
            document.getElementById('email-form').scrollIntoView({ behavior: 'smooth' });
        }

        function cancelEmailForm() {
            document.getElementById('email-form').style.display = 'none';
            document.getElementById('contact-form').reset();
        }

        function openKnowledgeBase() {
            alert('Opening Knowledge Base...\n\nRedirecting you to our help articles and tutorials.');
        }

        function toggleFaq(index) {
            const content = document.querySelector(`.faq-content-${index}`);
            const arrow = document.querySelector(`.faq-arrow-${index}`);
            
            if (content.classList.contains('open')) {
                content.classList.remove('open');
                arrow.style.transform = 'rotate(0deg)';
            } else {
                // Close all other FAQs
                document.querySelectorAll('.faq-content').forEach((item, i) => {
                    item.classList.remove('open');
                    document.querySelector(`.faq-arrow-${i}`).style.transform = 'rotate(0deg)';
                });
                
                // Open the clicked FAQ
                content.classList.add('open');
                arrow.style.transform = 'rotate(180deg)';
            }
        }

        function closeSuccessModal() {
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
            cancelEmailForm();
        }

        // Handle contact form submission
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic form validation
            const category = document.getElementById('category').value;
            const message = document.getElementById('message').value;
            
            if (!category) {
                alert('Please select an issue category.');
                return;
            }
            
            if (!message.trim()) {
                alert('Please enter a message describing your issue.');
                return;
            }
            
            // Simulate form submission
            const submitButton = e.target.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            
            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
            
            setTimeout(() => {
                submitButton.disabled = false;
                submitButton.textContent = originalText;
                
                // Show success modal
                document.getElementById('success-modal').classList.remove('hidden');
                document.getElementById('success-modal').classList.add('flex');
            }, 2000);
        });

        // Handle urgent checkbox
        document.getElementById('urgent-checkbox').addEventListener('change', function(e) {
            const prioritySelect = document.getElementById('priority');
            if (e.target.checked) {
                prioritySelect.value = 'urgent';
                prioritySelect.style.borderColor = '#dc2626';
                prioritySelect.style.backgroundColor = '#fef2f2';
            } else {
                prioritySelect.style.borderColor = '#d1d5db';
                prioritySelect.style.backgroundColor = 'white';
            }
        });

        // Auto-resize textarea
        document.getElementById('message').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Pre-populate form with tenant data
            const tenantData = {
                firstName: 'Jane',
                lastName: 'Doe',
                email: 'jane.doe@example.com',
                roomNumber: 'B-405'
            };
            
            document.getElementById('first-name').value = tenantData.firstName;
            document.getElementById('last-name').value = tenantData.lastName;
            document.getElementById('email').value = tenantData.email;
            document.getElementById('room-number').value = tenantData.roomNumber;
        });
    </script>

</body>
</html>