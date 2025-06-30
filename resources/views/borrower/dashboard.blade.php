<x-dashboard>
    <x-navbar></x-navbar>
    <!-- main content -->
    <div class="px-8 mb-8 mt-6">
        <!-- section 1 -->
        <div id="section1" class="flex flex-row items-center justify-center space-x-8 mb-8 ">
            <!-- First div -->
            <div style="width:32rem; height:12rem; gap:8rem; margin-right:150px" class="mr-6 bg-white rounded-lg border border-gray-200 shadow-sm flex flex-row justify-center items-center p-4">

                <div>
                    <h1 class="text-3xl font-semibold text-gray-900 mb-3">Your Active Loan</h1>
                    <span class="text-gray-600 text-sm">Payment remaining</span>
                </div>

                <div>
                    <span class="text-5xl font-bold text-gray-900 ">3</span>
                </div>
            </div>

            <!-- Second div -->
            <div style="width:32rem; height:12rem; gap:4rem" class="w-64 h-48 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex items-center justify-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-3">@YiyiK</h2>
                    <p class="text-gray-600 text-sm">Read your own review here</p>
                </div>

                <div style="width:7rem; height:9rem">
                    <img src="/images/headshot.png" alt="image" class="object-fit-cover w-full h-full rounded-sm">
                </div>

            </div>
        </div>

        <!-- section 2 loan list -->
        <div id="section2">
            <x-loan-list>
                Loan List
            </x-loan-list>
        </div>


        <!-- section3 loan package view -->
        <div id="section3">
            <div style="width:79rem;" class=" mx-auto px-6 mt-6">
                <!-- Header -->
                <div class="text-center mb-8">
                    <p class="text-4xl font-bold text-gray-900 mb-4">Loan Packages Available</p>
                    <p class="text-sm text-gray-600">Explore and apply for various loan packages that suit your needs</p>
                </div>

                <!-- Cards Grid -->
                <div style="gap:32px;" id="cards-container" class=" grid grid-cols-1 md:grid-cols-3 mb-8">
                    <!-- Cards will be populated by JavaScript -->
                </div>

                <!-- Load More Button -->
                <div class="flex justify-center">
                    <button id="load-more-btn"
                        class="bg-green-600 hover:bg-green-800 text-white px-6 py-3 mb-6 rounded-lg font-medium transition-colors duration-200">
                        Load More
                    </button>
                </div>
            </div>
        </div>

        <!-- section4 loan history -->
        <div id="section4">
            <x-loan-history>
                Loan History
            </x-loan-history>
        </div>




        <script>
            // Sample loan packages data
            const allLoanPackages = [{
                    category: "Flexible Terms",
                    type: "Personal Loan",
                    lender: "Awesome Lending Co.",
                    amount: "Up to $50,000",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Best for Mortgages",
                    type: "Home Loan",
                    lender: "Riri the cool lender",
                    amount: "Low Interest Rates",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Buy Your Dream Car",
                    type: "Auto Loan",
                    lender: "Rothrina Lender",
                    amount: "Quick Approval",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Start Your Business",
                    type: "Business Loan",
                    lender: "Enterprise Finance",
                    amount: "Up to $200,000",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Higher Education",
                    type: "Student Loan",
                    lender: "Education First",
                    amount: "Flexible Repayment",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Medical Expenses",
                    type: "Medical Loan",
                    lender: "HealthCare Finance",
                    amount: "No Collateral",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Debt Consolidation",
                    type: "Consolidation Loan",
                    lender: "DebtFree Solutions",
                    amount: "Lower Monthly Payments",
                    bgColor: "bg-green-300"
                },
                {
                    category: "Wedding Expenses",
                    type: "Wedding Loan",
                    lender: "Dream Wedding Finance",
                    amount: "Up to $75,000",

                },
                {
                    category: "Home Improvement",
                    type: "Renovation Loan",
                    lender: "Home Upgrade Capital",
                    amount: "Quick Processing",

                }
            ];

            // Variables for loan packages
            let loanPackagesShown = 0;
            const packagesPerLoad = 3;

            function createLoanCard(loan) {
                return `
            <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:bg-gray-50 transition-shadow duration-200">
            <a href="{{ route('borrower.loans.show', 12345) }}">
             <div style="background-color:#4ade80" class="h-48 relative flex items-center justify-center">
                    
                        <div style="position: absolute; top: 0; left:0; padding:0 10px;  background-color: rgba(229,231,235,0.8); ">
                            <span class="text-sm font-medium text-gray-800">${loan.category}</span>
                        </div>
                  
            
                    <div style=" display: flex; align-items: center; class="text-center flex items-center justify-center">
                        <h3 class="text-lg text-center justify-center font-semibold text-gray-800">${loan.type}</h3>
                    </div>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600 mb-1">${loan.lender}</p>
                    <p class="text-lg font-semibold text-gray-900">${loan.amount}</p>
                </div>
            </a>  
            </div>
        `;
            }

            function loadMoreCards() {
                const container = document.getElementById('cards-container');
                const loadMoreBtn = document.getElementById('load-more-btn');

                // Get next batch of items
                const nextItems = allLoanPackages.slice(loanPackagesShown, loanPackagesShown + packagesPerLoad);

                // Add new cards to the container
                nextItems.forEach(loan => {
                    container.innerHTML += createLoanCard(loan);
                });

                loanPackagesShown += nextItems.length;

                // Hide button if all items are shown
                if (loanPackagesShown >= allLoanPackages.length) {
                    loadMoreBtn.style.display = 'none';
                }
            }

            // Initialize when DOM is loaded
            document.addEventListener('DOMContentLoaded', function() {
                // Load initial loan packages
                loadMoreCards();

                // Add click event to load more button
                const loadMoreBtn = document.getElementById('load-more-btn');
                if (loadMoreBtn) {
                    loadMoreBtn.addEventListener('click', loadMoreCards);
                }
            });
        </script>

</x-dashboard>