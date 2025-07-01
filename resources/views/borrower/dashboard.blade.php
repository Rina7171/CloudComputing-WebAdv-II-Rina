<x-dashboard>
    <x-navbar></x-navbar>
    <!-- main content -->
    <div class="px-8 mb-8 mt-6">
        <!-- section 1 -->
        <div id="section1" class="flex flex-row items-center justify-center space-x-8 mb-8 ">
            <!-- First div - Active Loan -->
            <div style="width:32rem; height:12rem; gap:8rem; margin-right:150px"
                class="mr-6 bg-white rounded-lg border border-gray-200 shadow-sm flex flex-row justify-center items-center p-4">

                <div>
                    <h1 class="text-4xl font-semibold text-gray-900 mb-3">Your Active Loan</h1>
                    <span class="text-gray-600 text-sm">Payment remaining</span>
                </div>

                <div>
                    <span class="text-5xl font-bold text-gray-900 ">
                        {{ $activeLoans->sum(function($loan) {
                            return $loan->payments->where('status', 'pending')->count();
                        }) }}
                    </span>
                </div>
            </div>

            <!-- Second div - User Profile -->
            <div style="width:32rem; height:12rem; gap:4rem"
                class="w-64 h-48 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex items-center justify-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-3">
                        @if($borrowerProfile->telegram)
                        {{ $borrowerProfile->telegram }}
                        @else
                        {{ auth()->user()->name }}
                        @endif
                    </h2>
                    <p class="text-gray-600 text-sm">Read your own review here</p>
                </div>

                <div style="width:7rem; height:7rem">
                    @if($borrowerProfile->profile_pic)
                    <img src="{{ asset('storage/' . $borrowerProfile->profile_pic) }}"
                        onError="this.src='https://scontent.fpnh12-1.fna.fbcdn.net/v/t39.30808-1/486609156_1698468877733753_8366379834149765621_n.jpg?stp=dst-jpg_s480x480_tt6&_nc_cat=102&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeFfVOZdutetDKeyZ0Qg_SXj3lit5DFvJnreWK3kMW8met388G9-4eZujfhsDZpVrJWZlzYcY-1_-EqXxfXBLTFs&_nc_ohc=L-krkeKFlgwQ7kNvwFt6eh4&_nc_oc=AdmWZG5m9YGQ6Ugsxy8Bj8_Zk8OzEsTUWt9FPsmw_b2CjfGYjedWU8pQywTWywpONXs&_nc_zt=24&_nc_ht=scontent.fpnh12-1.fna&_nc_gid=1U98QkSoP2h6cLjx_-0DTw&oh=00_AfN80k6zjarC23eH2Df-IS4O4OE2FllJwIaUSIEJok-aMg&oe=686981B7'"
                        alt="Profile" class="object-cover w-full h-full rounded-sm">
                    @else
                    <img src="/images/headshot.png" alt="Default Profile"
                        class="object-fit-cover w-full h-full rounded-sm">
                    @endif
                </div>
            </div>
        </div>

        <!-- section 2 loan list -->
        <div id="section2">
            <x-loan-list>
                <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Your Active Loans</h2>

                    @if($activeLoans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Loan Name</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Amount</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Interest Rate</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Next Payment</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Lender</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($activeLoans as $loan)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->loan_name }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">${{ number_format($loan->amount, 2) }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->interest_rate }}%</td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @php
                                        $nextPayment = $loan->payments->where('status', 'pending')->first();
                                        @endphp
                                        {{ $nextPayment ? $nextPayment->due_date : 'N/A' }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->lenderProfile->user->name }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <a href="{{ route('borrower.loans.show', $loan->id) }}"
                                            class="text-green-600 hover:text-green-900">View Details</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <p class="text-gray-600">You don't have any active loans.</p>
                        <a href="{{ route('borrower.loan-requests.create') }}"
                            class="mt-4 inline-block px-6 py-2 bg-green-600 text-white font-medium rounded hover:bg-green-700">
                            Apply for a Loan
                        </a>
                    </div>
                    @endif
                </div>
            </x-loan-list>
        </div>

        <!-- section3 loan package view -->
        <div id="section3">
            <div style="width:79rem;" class="mx-auto px-6 mt-6">
                <!-- Header -->
                <div class="text-center mb-8">
                    <p class="text-4xl font-bold text-gray-900 mb-4">Loan Packages Available</p>
                    <p class="text-sm text-gray-600">Explore and apply for various loan packages that suit your needs
                    </p>
                </div>

                <!-- Cards Grid -->
                <div style="gap:32px;" id="cards-container" class="grid grid-cols-1 md:grid-cols-3 mb-8">
                    @if(isset($loanPackages) && $loanPackages->count() > 0)
                    @foreach($loanPackages->take(3) as $package)
                    <div
                        class="bg-white rounded-lg shadow-sm overflow-hidden hover:bg-gray-50 transition-shadow duration-200">
                        <a href="{{ route('borrower.loans.show', $package->id) }}">
                            <div style="background-color:#4ade80"
                                class="h-48 relative flex items-center justify-center">
                                <div
                                    style="position: absolute; top: 0; left:0; padding:0 10px; background-color: rgba(229,231,235,0.8);">
                                    <span class="text-sm font-medium text-gray-800">{{ $package->name }}</span>
                                </div>
                                <div style="display: flex; align-items: center;"
                                    class="text-center flex items-center justify-center">
                                    <h3 class="text-lg text-center justify-center font-semibold text-gray-800">
                                        {{ $package->name }}
                                    </h3>
                                </div>
                            </div>
                            <div class="p-4">
                                <p class="text-sm text-gray-600 mb-1">{{ $package->lenderProfile->user->name }}</p>
                                <p class="text-lg font-semibold text-gray-900">${{ number_format($package->amount, 2) }}
                                    at {{ $package->interest_rate }}%</p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    @endif
                </div>

                <!-- Load More Button -->
                <div class="flex justify-center">
                    @if(isset($loanPackages) && $loanPackages->count() > 3)
                    <a href="#"
                        class="bg-green-600 hover:bg-green-800 text-white px-6 py-3 mb-6 rounded-lg font-medium transition-colors duration-200">
                        View All Packages
                    </a>
                    @else
                    <button id="load-more-btn"
                        class="bg-green-600 hover:bg-green-800 text-white px-6 py-3 mb-6 rounded-lg font-medium transition-colors duration-200">
                        Load More
                    </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- section4 loan history -->
        <div id="section4">
            <x-loan-history>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Loan History</h2>

                    @if($completedLoans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Loan Name</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Amount</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Interest Rate</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Duration</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Lender</th>
                                    <th
                                        class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                                        Completion Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($completedLoans as $loan)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->loan_name }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">${{ number_format($loan->amount, 2) }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->interest_rate }}%</td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->duration }} months</td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->lenderProfile->user->name }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">{{ $loan->updated_at->format('M d, Y') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <p class="text-gray-600">You don't have any completed loans yet.</p>
                    </div>
                    @endif
                </div>
            </x-loan-history>
        </div>

        <script>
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

                // Only load static data if container is empty
                if (container.children.length > 0) {
                    return;
                }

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
                const container = document.getElementById('cards-container');

                // Only load static data if no dynamic data
                if (container && container.children.length === 0) {
                    loadMoreCards();
                }

                // Add click event to load more button
                const loadMoreBtn = document.getElementById('load-more-btn');
                if (loadMoreBtn) {
                    loadMoreBtn.addEventListener('click', loadMoreCards);
                }
            });
        </script>
    </div>
</x-dashboard>