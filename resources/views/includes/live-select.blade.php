<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Search Select</title>
    <!-- Tailwind CSS for modern styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom CSS to hide the dropdown by default */
        .dropdown-hidden {
            display: none;
        }
        /* Custom scrollbar styling for better aesthetics */
        .dropdown-options::-webkit-scrollbar {
            width: 8px;
        }
        .dropdown-options::-webkit-scrollbar-track {
            background: #f1f5f9; /* slate-100 */
            border-radius: 10px;
        }
        .dropdown-options::-webkit-scrollbar-thumb {
            background-color: #94a3b8; /* slate-400 */
            border-radius: 10px;
            border: 2px solid #f1f5f9;
        }
        /* This rule ensures the dropdown container scrolls independently when content overflows */
        .dropdown-options {
            max-height: 200px;
            overflow-y: auto;
        }
        /* Style for the active item during keyboard navigation */
        .active-option {
            background-color: #e0e7ff; /* indigo-100 */
            color: #4338ca; /* indigo-700 */
        }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">

    <!-- Main container for the live search select component -->
    <div class="relative w-full max-w-sm font-sans">
        
        <!-- Label for the input field -->
        <label for="search-input" class="block text-sm font-medium text-slate-700 mb-1">
            Search for a Country
        </label>
        
        <!-- Search input field with Tailwind styling and ARIA attributes for accessibility -->
        <input 
            type="text" 
            id="search-input" 
            placeholder="Type to search..." 
            aria-label="Search for a country"
            aria-autocomplete="list"
            aria-controls="dropdown-options"
            aria-expanded="false"
            class="w-full px-4 py-2 text-base text-slate-800 bg-white border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200"
        >
        
        <!-- Dropdown container for the search results -->
        <div 
            id="dropdown-options" 
            role="listbox" 
            class="dropdown-hidden absolute z-10 w-full mt-2 bg-white border border-slate-300 rounded-lg shadow-lg">
            <!-- Options will be dynamically inserted here by JavaScript -->
        </div>

    </div>

    <script>
        /**
         * Represents a live search select component.
         * Encapsulates all the functionality for the component in a class.
         */
        class LiveSearchSelect {
            /**
             * Initializes the component with a data source and DOM elements.
             * @param {string[]} data - The array of options to search through.
             * @param {HTMLElement} searchInput - The input element for searching.
             * @param {HTMLElement} dropdownOptions - The dropdown container for results.
             */
            constructor(data, searchInput, dropdownOptions) {
                this.data = data;
                this.searchInput = searchInput;
                this.dropdownOptions = dropdownOptions;
                this.filteredData = [];
                this.activeIndex = -1; // -1 indicates no item is active
                this.isOpen = false;

                // Bind event handlers to the class instance
                this.handleInput = this.handleInput.bind(this);
                this.handleFocus = this.handleFocus.bind(this);
                this.handleKeydown = this.handleKeydown.bind(this);
                this.handleDocumentClick = this.handleDocumentClick.bind(this);
                this.handleOptionClick = this.handleOptionClick.bind(this);

                // Initial setup
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.renderOptions(this.data);
            }

            /**
             * Sets up all the event listeners for the component.
             */
            setupEventListeners() {
                this.searchInput.addEventListener('input', this.handleInput);
                this.searchInput.addEventListener('focus', this.handleFocus);
                this.searchInput.addEventListener('keydown', this.handleKeydown);
                this.dropdownOptions.addEventListener('click', this.handleOptionClick);
                document.addEventListener('click', this.handleDocumentClick);
            }

            /**
             * Handles the 'input' event on the search input field.
             * Filters the data and updates the dropdown.
             */
            handleInput(event) {
                const searchTerm = event.target.value.toLowerCase();
                this.filteredData = this.data.filter(item => 
                    item.toLowerCase().includes(searchTerm)
                );
                this.renderOptions(this.filteredData);
                this.activeIndex = -1;
                this.updateAriaActiveDescendant();
                
                if (searchTerm.length > 0) {
                    this.showDropdown();
                } else {
                    this.hideDropdown();
                }
            }

            /**
             * Handles the 'focus' event on the search input field.
             */
            handleFocus() {
                this.renderOptions(this.data);
                this.showDropdown();
            }

            /**
             * Handles keyboard navigation and actions.
             */
            handleKeydown(event) {
                switch (event.key) {
                    case 'ArrowDown':
                        event.preventDefault();
                        this.activeIndex = (this.activeIndex + 1) % this.filteredData.length;
                        this.highlightActiveOption();
                        break;
                    case 'ArrowUp':
                        event.preventDefault();
                        this.activeIndex = (this.activeIndex - 1 + this.filteredData.length) % this.filteredData.length;
                        this.highlightActiveOption();
                        break;
                    case 'Enter':
                        event.preventDefault();
                        if (this.activeIndex !== -1) {
                            this.selectOption(this.filteredData[this.activeIndex]);
                        }
                        break;
                    case 'Escape':
                        this.hideDropdown();
                        break;
                }
            }

            /**
             * Handles a click event on an option in the dropdown using event delegation.
             */
            handleOptionClick(event) {
                const clickedOption = event.target.closest('[role="option"]');
                if (clickedOption) {
                    this.selectOption(clickedOption.dataset.value);
                }
            }
            
            /**
             * Selects an option and updates the input value.
             * @param {string} value - The value of the selected option.
             */
            selectOption(value) {
                this.searchInput.value = value;
                this.hideDropdown();
            }

            /**
             * Handles a click event outside the component to close the dropdown.
             */
            handleDocumentClick(event) {
                const isClickInside = this.searchInput.contains(event.target) || this.dropdownOptions.contains(event.target);
                if (!isClickInside) {
                    this.hideDropdown();
                }
            }

            /**
             * Renders the options in the dropdown based on filtered data.
             * @param {string[]} options - The array of options to render.
             */
            renderOptions(options) {
                this.dropdownOptions.innerHTML = '';
                this.filteredData = options;

                if (this.filteredData.length === 0) {
                    const noResults = document.createElement('div');
                    noResults.className = 'px-4 py-2 text-sm text-slate-500 cursor-not-allowed';
                    noResults.textContent = 'No countries found.';
                    this.dropdownOptions.appendChild(noResults);
                    return;
                }

                this.filteredData.forEach((item, index) => {
                    const optionDiv = document.createElement('div');
                    optionDiv.className = 'px-4 py-2 text-sm text-slate-700 cursor-pointer hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-150';
                    optionDiv.textContent = item;
                    optionDiv.setAttribute('role', 'option');
                    optionDiv.setAttribute('id', `option-${index}`);
                    optionDiv.setAttribute('data-value', item);
                    this.dropdownOptions.appendChild(optionDiv);
                });
            }

            /**
             * Highlights the currently active option based on keyboard navigation.
             */
            highlightActiveOption() {
                const options = this.dropdownOptions.querySelectorAll('[role="option"]');
                options.forEach((option, index) => {
                    if (index === this.activeIndex) {
                        option.classList.add('active-option');
                        option.setAttribute('aria-selected', 'true');
                        option.scrollIntoView({ block: 'nearest' });
                    } else {
                        option.classList.remove('active-option');
                        option.setAttribute('aria-selected', 'false');
                    }
                });
                this.updateAriaActiveDescendant();
            }

            /**
             * Updates the `aria-activedescendant` attribute on the input field.
             */
            updateAriaActiveDescendant() {
                const activeOptionId = this.activeIndex !== -1 ? `option-${this.activeIndex}` : '';
                this.searchInput.setAttribute('aria-activedescendant', activeOptionId);
            }

            /**
             * Shows the dropdown and updates ARIA attributes.
             */
            showDropdown() {
                if (this.isOpen) return;
                this.dropdownOptions.classList.remove('dropdown-hidden');
                this.searchInput.setAttribute('aria-expanded', 'true');
                this.isOpen = true;
            }

            /**
             * Hides the dropdown and updates ARIA attributes.
             */
            hideDropdown() {
                if (!this.isOpen) return;
                this.dropdownOptions.classList.add('dropdown-hidden');
                this.searchInput.setAttribute('aria-expanded', 'false');
                this.activeIndex = -1;
                this.updateAriaActiveDescendant();
                this.isOpen = false;
            }
        }

        // Data to be used for the live search.
        const countries = [
            'Afghanistan', 'Albania', 'Algeria', 'Andorra', 'Angola', 'Antigua and Barbuda', 'Argentina',
            'Armenia', 'Australia', 'Austria', 'Azerbaijan', 'Bahamas', 'Bahrain', 'Bangladesh',
            'Barbados', 'Belarus', 'Belgium', 'Belize', 'Benin', 'Bhutan', 'Bolivia', 'Bosnia and Herzegovina',
            'Botswana', 'Brazil', 'Brunei', 'Bulgaria', 'Burkina Faso', 'Burundi', 'Cabo Verde',
            'Cambodia', 'Cameroon', 'Canada', 'Central African Republic', 'Chad', 'Chile', 'China',
            'Colombia', 'Comoros', 'Congo (Congo-Brazzaville)', 'Costa Rica', 'Cote d\'Ivoire', 'Croatia',
            'Cuba', 'Cyprus', 'Czechia (Czech Republic)', 'Democratic Republic of the Congo', 'Denmark',
            'Djibouti', 'Dominica', 'Dominican Republic', 'Ecuador', 'Egypt', 'El Salvador',
            'Equatorial Guinea', 'Eritrea', 'Estonia', 'Eswatini (formerly Swaziland)', 'Ethiopia',
            'Fiji', 'Finland', 'France', 'Gabon', 'Gambia', 'Georgia', 'Germany', 'Ghana', 'Greece',
            'Grenada', 'Guatemala', 'Guinea', 'Guinea-Bissau', 'Guyana', 'Haiti', 'Holy See',
            'Honduras', 'Hungary', 'Iceland', 'India', 'Indonesia', 'Iran', 'Iraq', 'Ireland',
            'Israel', 'Italy', 'Jamaica', 'Japan', 'Jordan', 'Kazakhstan', 'Kenya', 'Kiribati',
            'Kuwait', 'Kyrgyzstan', 'Laos', 'Latvia', 'Lebanon', 'Lesotho', 'Liberia', 'Libya',
            'Liechtenstein', 'Lithuania', 'Luxembourg', 'Madagascar', 'Malawi', 'Malaysia', 'Maldives',
            'Mali', 'Malta', 'Marshall Islands', 'Mauritania', 'Mauritius', 'Mexico', 'Micronesia',
            'Moldova', 'Monaco', 'Mongolia', 'Montenegro', 'Morocco', 'Mozambique', 'Myanmar (formerly Burma)',
            'Namibia', 'Nauru', 'Nepal', 'Netherlands', 'New Zealand', 'Nicaragua', 'Niger', 'Nigeria',
            'North Korea', 'North Macedonia (formerly Macedonia)', 'Norway', 'Oman', 'Pakistan',
            'Palau', 'Palestine State', 'Panama', 'Papua New Guinea', 'Paraguay', 'Peru', 'Philippines',
            'Poland', 'Portugal', 'Qatar', 'Romania', 'Russia', 'Rwanda', 'Saint Kitts and Nevis',
            'Saint Lucia', 'Saint Vincent and the Grenadines', 'Samoa', 'San Marino', 'Sao Tome and Principe',
            'Saudi Arabia', 'Senegal', 'Serbia', 'Seychelles', 'Sierra Leone', 'Singapore', 'Slovakia',
            'Slovenia', 'Solomon Islands', 'Somalia', 'South Africa', 'South Korea', 'South Sudan',
            'Spain', 'Sri Lanka', 'Sudan', 'Suriname', 'Sweden', 'Switzerland', 'Syria', 'Taiwan',
            'Tajikistan', 'Tanzania', 'Thailand', 'Timor-Leste', 'Togo', 'Tonga', 'Trinidad and Tobago',
            'Tunisia', 'Turkey', 'Turkmenistan', 'Tuvalu', 'Uganda', 'Ukraine', 'United Arab Emirates',
            'United Kingdom', 'United States of America', 'Uruguay', 'Uzbekistan', 'Vanuatu',
            'Venezuela', 'Vietnam', 'Yemen', 'Zambia', 'Zimbabwe'
        ];
        
        // Wait for the DOM to be fully loaded before initializing the component
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('search-input');
            const dropdownOptions = document.getElementById('dropdown-options');
            new LiveSearchSelect(countries, searchInput, dropdownOptions);
        });

    </script>

</body>
</html>
