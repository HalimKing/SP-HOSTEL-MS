<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Issue - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .issue-category {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .issue-category:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .issue-category.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .priority-badge {
            transition: all 0.2s ease;
        }
        .photo-upload {
            border: 2px dashed #d1d5db;
            transition: all 0.3s ease;
        }
        .photo-upload.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .photo-preview {
            position: relative;
            display: inline-block;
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
                        <h1 class="text-xl font-semibold text-gray-900">Report Issue</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Room B-405</span>
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-semibold text-sm">JD</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">What issue would you like to report?</h2>
            <p class="text-gray-600">Select the type of issue and provide details. We'll address it as quickly as possible.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Issue Report Form -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Issue Categories -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Issue Category</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="issue-categories">
                        <!-- Categories will be populated by JavaScript -->
                    </div>
                </div>

                <!-- Issue Details Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6" id="issue-form" style="display: none;">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Issue Details</h3>
                    <form id="report-form" class="space-y-6">
                        
                        <!-- Basic Information -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                <select id="location" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select location</option>
                                    <option value="my-room">My Room (B-405)</option>
                                    <option value="bathroom">Bathroom</option>
                                    <option value="kitchen">Kitchen</option>
                                    <option value="common-area">Common Area</option>
                                    <option value="hallway">Hallway</option>
                                    <option value="laundry">Laundry Room</option>
                                    <option value="parking">Parking Area</option>
                                    <option value="entrance">Building Entrance</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label for="priority" class="block text-sm font-medium text-gray-700 mb-2">Priority Level</label>
                                <select id="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="low">Low - Can wait a few days</option>
                                    <option value="medium">Medium - Needs attention soon</option>
                                    <option value="high">High - Needs attention today</option>
                                    <option value="urgent">Urgent - Immediate attention needed</option>
                                </select>
                            </div>
                        </div>

                        <!-- Issue Title -->
                        <div>
                            <label for="issue-title" class="block text-sm font-medium text-gray-700 mb-2">Issue Title</label>
                            <input type="text" id="issue-title" placeholder="Brief description of the issue" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Detailed Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Detailed Description</label>
                            <textarea id="description" rows="4" placeholder="Please provide a detailed description of the issue, including when it started, how often it occurs, and any other relevant information..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            <p class="text-xs text-gray-500 mt-1">The more details you provide, the faster we can resolve your issue</p>
                        </div>

                        <!-- Photo Upload -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Photos (Optional)</label>
                            <div class="photo-upload rounded-lg p-6 text-center cursor-pointer" id="photo-upload" onclick="document.getElementById('file-input').click()">
                                <input type="file" id="file-input" multiple accept="image/*" class="hidden" onchange="handleFileSelect(event)">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <p class="text-gray-600 font-medium">Click to upload photos</p>
                                <p class="text-sm text-gray-500">or drag and drop images here</p>
                                <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 10MB each</p>
                            </div>
                            <div id="photo-previews" class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4"></div>
                        </div>

                        <!-- Preferred Contact Method -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Preferred Contact Method</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="contact-method" value="email" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500" checked>
                                    <span class="ml-2 text-sm text-gray-700">Email (jane.doe@example.com)</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="contact-method" value="phone" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Phone Call</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="contact-method" value="visit" class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">In-person visit</span>
                                </label>
                            </div>
                        </div>

                        <!-- Availability -->
                        <div id="availability-section" style="display: none;">
                            <label for="availability" class="block text-sm font-medium text-gray-700 mb-2">Best Time to Contact/Visit</label>
                            <input type="text" id="availability" placeholder="e.g., Weekdays 9AM-5PM, Available anytime, etc." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>

                        <!-- Emergency Checkbox -->
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <label class="flex items-start space-x-3">
                                <input type="checkbox" id="emergency-checkbox" class="mt-1 h-4 w-4 text-red-600 border-red-300 rounded focus:ring-red-500">
                                <div>
                                    <span class="text-sm font-medium text-red-800">This is an emergency</span>
                                    <p class="text-xs text-red-700 mt-1">Check this box if the issue poses immediate safety risks, causes property damage, or severely impacts habitability</p>
                                </div>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4 pt-4">
                            <button type="button" onclick="resetForm()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                                Reset
                            </button>
                            <button type="submit" id="submit-button" class="px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200 flex items-center space-x-2">
                                <span id="submit-text">Submit Report</span>
                                <svg class="w-4 h-4 loading-spinner hidden" id="loading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Tips -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">Quick Tips</h3>
                    <ul class="space-y-2 text-sm text-blue-800">
                        <li class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Include photos for faster resolution</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Be specific about the location</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Mention when the issue started</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Choose the correct priority level</span>
                        </li>
                    </ul>
                </div>

                <!-- Response Times -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Expected Response Times</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Urgent</span>
                            </div>
                            <span class="text-sm text-gray-600">Within 1 hour</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">High</span>
                            </div>
                            <span class="text-sm text-gray-600">Same day</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Medium</span>
                            </div>
                            <span class="text-sm text-gray-600">1-2 days</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                <span class="text-sm font-medium text-gray-700">Low</span>
                            </div>
                            <span class="text-sm text-gray-600">3-5 days</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Reports -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Recent Reports</h3>
                    <div class="space-y-3">
                        <div class="border-l-4 border-green-400 pl-4 py-2">
                            <p class="text-sm font-medium text-gray-900">Leaky faucet - Bathroom</p>
                            <p class="text-xs text-gray-500">Resolved - 3 days ago</p>
                        </div>
                        <div class="border-l-4 border-blue-400 pl-4 py-2">
                            <p class="text-sm font-medium text-gray-900">WiFi connectivity issues</p>
                            <p class="text-xs text-gray-500">In Progress - 1 day ago</p>
                        </div>
                        <div class="border-l-4 border-yellow-400 pl-4 py-2">
                            <p class="text-sm font-medium text-gray-900">Noisy air conditioner</p>
                            <p class="text-xs text-gray-500">Pending - 5 days ago</p>
                        </div>
                    </div>
                    <button class="w-full mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                        View All Reports
                    </button>
                </div>

                <!-- Emergency Contact -->
                <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-red-900">Emergency?</h3>
                    </div>
                    <p class="text-sm text-red-800 mb-4">
                        For immediate safety hazards, call our emergency hotline first, then submit a report.
                    </p>
                    <button class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Emergency Hotline: +1 (555) 999-0000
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
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Report Submitted Successfully!</h3>
                <p class="text-gray-600 mb-2">Ticket #<span id="ticket-number">MT-2024-0815</span></p>
                <p class="text-gray-600 mb-6">Your issue has been reported and assigned to our maintenance team. You'll receive updates via your preferred contact method.</p>
                <div class="space-y-3">
                    <button onclick="goToDashboard()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                        Return to Dashboard
                    </button>
                    <button onclick="closeModal()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition duration-200">
                        Report Another Issue
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedCategory = null;
        let uploadedFiles = [];

        // Issue categories data
        const issueCategories = [
            {
                id: 'maintenance',
                name: 'Maintenance & Repairs',
                icon: 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100-4m0 4v2m0-6V4',
                color: 'blue',
                examples: 'Plumbing, electrical, appliances'
            },
            {
                id: 'cleanliness',
                name: 'Cleaning Issues',
                icon: 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                color: 'green',
                examples: 'Common areas, garbage, pest control'
            },
            {
                id: 'safety',
                name: 'Safety & Security',
                icon: 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                color: 'red',
                examples: 'Locks, lighting, emergency exits'
            },
            {
                id: 'noise',
                name: 'Noise Complaints',
                icon: 'M15.536 2.464a9 9 0 010 12.728M12.293 5.293a5 5 0 010 7.072M9.586 8.586a2 2 0 000 2.828m10.586-5A9 9 0 0112 2a9 9 0 00-7.536 1.464',
                color: 'yellow',
                examples: 'Loud music, parties, disturbances'
            },
            {
                id: 'utilities',
                name: 'Utilities',
                icon: 'M13 10V3L4 14h7v7l9-11h-7z',
                color: 'purple',
                examples: 'Internet, electricity, water, heating'
            },
            {
                id: 'other',
                name: 'Other Issues',
                icon: 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                color: 'gray',
                examples: 'Questions, suggestions, other concerns'
            }
        ];

        function goBack() {
            window.history.back();
        }

        function renderIssueCategories() {
            const container = document.getElementById('issue-categories');
            container.innerHTML = '';

            issueCategories.forEach(category => {
                const colorClasses = {
                    blue: 'bg-blue-100 text-blue-600',
                    green: 'bg-green-100 text-green-600',
                    red: 'bg-red-100 text-red-600',
                    yellow: 'bg-yellow-100 text-yellow-600',
                    purple: 'bg-purple-100 text-purple-600',
                    gray: 'bg-gray-100 text-gray-600'
                };

                const categoryElement = document.createElement('div');
                categoryElement.className = `issue-category border-2 border-gray-200 rounded-lg p-4 ${category.id === selectedCategory ? 'selected' : ''}`;
                categoryElement.onclick = () => selectCategory(category.id);
                
                categoryElement.innerHTML = `
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 ${colorClasses[category.color]} rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${category.icon}"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-900">${category.name}</h4>
                            <p class="text-xs text-gray-500">${category.examples}</p>
                        </div>
                    </div>
                `;
                
                container.appendChild(categoryElement);
            });
        }

        function selectCategory(categoryId) {
            selectedCategory = categoryId;
            renderIssueCategories();
            document.getElementById('issue-form').style.display = 'block';
            document.getElementById('issue-form').scrollIntoView({ behavior: 'smooth' });
        }

        function handleFileSelect(event) {
            const files = Array.from(event.target.files);
            files.forEach(file => {
                if (file.type.startsWith('image/') && file.size <= 10 * 1024 * 1024) {
                    uploadedFiles.push(file);
                    displayPhotoPreview(file);
                }
            });
        }

        function displayPhotoPreview(file) {
            const previewContainer = document.getElementById('photo-previews');
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'photo-preview relative';
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-24 object-cover rounded-lg border border-gray-200">
                    <button type="button" onclick="removePhoto(this, '${file.name}')" 
                            class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600">
                        ×
                    </button>
                    <p class="text-xs text-gray-500 mt-1 truncate">${file.name}</p>
                `;
                previewContainer.appendChild(previewDiv);
            };
            
            reader.readAsDataURL(file);
        }

        function removePhoto(button, fileName) {
            uploadedFiles = uploadedFiles.filter(file => file.name !== fileName);
            button.parentElement.remove();
        }

        function resetForm() {
            selectedCategory = null;
            uploadedFiles = [];
            document.getElementById('issue-form').style.display = 'none';
            document.getElementById('report-form').reset();
            document.getElementById('photo-previews').innerHTML = '';
            document.getElementById('availability-section').style.display = 'none';
            renderIssueCategories();
        }

        function goToDashboard() {
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
            alert('Returning to dashboard...');
        }

        function closeModal() {
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
            resetForm();
        }

        function generateTicketNumber() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            return `MT-${year}${month}${day}-${random}`;
        }

        // Handle drag and drop for photo upload
        const photoUpload = document.getElementById('photo-upload');
        
        photoUpload.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        photoUpload.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        photoUpload.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            const files = Array.from(e.dataTransfer.files);
            files.forEach(file => {
                if (file.type.startsWith('image/') && file.size <= 10 * 1024 * 1024) {
                    uploadedFiles.push(file);
                    displayPhotoPreview(file);
                }
            });
        });

        // Handle contact method changes
        document.querySelectorAll('input[name="contact-method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const availabilitySection = document.getElementById('availability-section');
                if (this.value === 'phone' || this.value === 'visit') {
                    availabilitySection.style.display = 'block';
                } else {
                    availabilitySection.style.display = 'none';
                }
            });
        });

        // Handle emergency checkbox
        document.getElementById('emergency-checkbox').addEventListener('change', function(e) {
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

        // Handle priority level changes with visual feedback
        document.getElementById('priority').addEventListener('change', function() {
            const emergency = document.getElementById('emergency-checkbox');
            if (this.value === 'urgent') {
                emergency.checked = true;
            } else {
                emergency.checked = false;
            }
        });

        // Auto-resize textarea
        document.getElementById('description').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Handle form submission
        document.getElementById('report-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Form validation
            const location = document.getElementById('location').value;
            const title = document.getElementById('issue-title').value.trim();
            const description = document.getElementById('description').value.trim();
            
            if (!location) {
                alert('Please select a location for the issue.');
                return;
            }
            
            if (!title) {
                alert('Please provide an issue title.');
                return;
            }
            
            if (!description) {
                alert('Please provide a detailed description of the issue.');
                return;
            }
            
            // Show loading state
            const submitButton = document.getElementById('submit-button');
            const submitText = document.getElementById('submit-text');
            const loadingIcon = document.getElementById('loading-icon');
            
            submitButton.disabled = true;
            submitText.textContent = 'Submitting Report...';
            loadingIcon.classList.remove('hidden');
            
            // Simulate form submission
            setTimeout(() => {
                // Generate ticket number
                const ticketNumber = generateTicketNumber();
                document.getElementById('ticket-number').textContent = ticketNumber;
                
                // Reset button state
                submitButton.disabled = false;
                submitText.textContent = 'Submit Report';
                loadingIcon.classList.add('hidden');
                
                // Show success modal
                document.getElementById('success-modal').classList.remove('hidden');
                document.getElementById('success-modal').classList.add('flex');
            }, 2000);
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            renderIssueCategories();
            
            // Pre-populate tenant data
            const tenantData = {
                name: 'Jane Doe',
                email: 'jane.doe@example.com',
                room: 'B-405'
            };
            
            // Set default location to tenant's room
            document.getElementById('location').addEventListener('change', function() {
                if (this.value === 'my-room') {
                    // Could auto-fill additional room-specific details here
                }
            });
        });
    </script>

</body>
</html>