<x-dashboard>
    <x-nav-bar></x-nav-bar>
    <!-- main content -->
    <div class="px-8 mb-10 mt-6">
        <!-- section 1 -->
        <div id="section1" class="flex flex-row items-center justify-center space-x-8 mb-8 ">
            <!-- First div -->
            <div style="width:32rem; height:12rem; gap:8rem; margin-right:150px"
                class="mr-6 bg-white rounded-lg border border-gray-200 shadow-sm flex flex-row justify-center items-center p-4">

                <div>
                    <h1 class="text-3xl font-semibold text-gray-900 mb-3">Your Active Loan</h1>
                    <span class="text-gray-600 text-sm">Active package remaining</span>
                </div>

                <div>
                    <span class="text-5xl font-bold text-gray-900 ">{{ $activeLoanPackages->count() }}</span>
                </div>
            </div>

            <!-- Second div -->

            <div style="width:32rem; height:12rem; gap:4rem"
                class="w-64 h-48 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex items-center justify-center">
                <div>
                    <a href="/lender/rate-borrower">
                        <h2 class="text-4xl font-bold text-gray-900 mb-3 underline">
                            {{ auth()->user()->lastname }} {{ auth()->user()->firstname }}
                        </h2>
                    </a>
                    <p class="text-gray-600 text-sm">Review your last borrower</p>
                </div>

                <div style="width:8rem; height:8rem">
                    <img src="https://avatar.iran.liara.run/public" alt="image"
                        class="object-fit-cover w-full h-full rounded-sm">
                </div>

            </div>
        </div>
        <!-- section 2a drop loan here -->
        <div id="section2a" style="width:76rem;"
            class="bg-white rounded-lg shadow-sm p-2 mb-10 flex flex-row justify-between items-center mx-auto border-2 border-gray-200  overflow-hidden">
            <div class="w-52 h-40 ml-12">
                <img src="/images/image.png" alt="piggybank">
            </div>

            <div class="flex flex-col items-center justify-center">
                <a href="/lender/create-loan-package" class="flex flex-col items-center">
                    <div
                        class="w-12 h-12 bg-green-700 rounded-lg flex items-center justify-center mb-4 hover:bg-green-800 hover:scale-105 transition-all duration-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                </a>
                <h1 class="text-gray-600 text-sm">Drop your package Here</h1>
            </div>

            <div class="w-52 h-40 mr-12">
                <img src="/images/image.png" alt="piggybank">
            </div>
        </div>

        <!-- section 2 loan list -->
        <div id="section2" class="mb-10">
            <div style="width:76rem;"
                class="py-6 bg-white rounded-lg shadow-sm   justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
                <h2 class="px-8 text-xl font-semibold text-gray-900 mb-6">Loan List</h2>

                <!-- Table -->
                <div>
                    <table class="w-full px-16">
                        <thead>
                            <tr style="background-color: #D9D9D9" class="custom-bg text-left py-3">
                                <th class="text-center py-3  text-sm font-bold text-gray-600">No.</th>
                                <th class="text-center text-sm font-bold text-gray-600">Loan Name</th>
                                <th class="text-center text-sm font-bold text-gray-600">Amount</th>
                                <th class="text-center text-sm font-bold text-gray-600">Interest</th>
                                <th class="text-center text-sm font-bold text-gray-600">Duration</th>
                                <th class="text-center text-sm font-bold text-gray-600">Status</th>
                                <th class="text-center text-sm font-bold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="px-12">
                            @if(isset($activeLoanPackages) && $activeLoanPackages->count() > 0)
                            @foreach($activeLoanPackages as $index => $loanPackage)
                            <tr class="text-center border-b border-gray-100 hover:bg-gray-100 cursor-pointer" href="#">
                                <td class=" px-6 py-4 text-md text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-md font-medium text-gray-900">
                                    {{ $loanPackage->name }}
                                </td>
                                <td class="px-6 py-4 text-md font-medium text-gray-900">
                                    ${{ number_format($loanPackage->amount, 2) }}</td>
                                <td class="px-6 py-4 text-md text-gray-600">{{ $loanPackage->interest_rate }}%</td>
                                <td class="px-6 py-4 text-md text-gray-600">
                                    {{ $loanPackage->duration }}
                                </td>
                                <td class="px-6 py-4 text-md text-gray-600">
                                    @if($loanPackage->status == 'available')
                                    <span
                                        class="text-green-600 px-2 py-1 rounded-md bg-green-100 border-2 border-green-600">Available</span>
                                    @elseif($loanPackage->status == 'active')
                                    <span
                                        class="text-yellow-600 px-2 py-1 rounded-md bg-yellow-100 border-2 border-yellow-600">Active</span>
                                    @endif
                                    @if($loanPackage->status == 'requested')
                                    <span
                                        class="text-red-600 px-2 py-1 rounded-md bg-red-100 border-2 border-red-600">Requested</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-md text-gray-600">
                                    <a href="{{ route('lender.loan-packages.show', $loanPackage->id) }}"
                                        class="text-green-600 hover:text-green-900 font-bold">
                                        View Loan
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No loans found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- View More Button -->
                @if(isset($showViewMore) && $showViewMore)
                <div class="flex justify-center mt-6">
                    <a href="{{ route('borrower.loans.index') }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                        View more
                    </a>
                </div>
                @endif
            </div>
        </div>


        <!-- section3 loan package view -->
        <div id="section3" style=" width:79rem;" class=" mx-auto px-6 mt-6 mb-10">
            <div class="text-left mb-8">
                <p class="text-3xl font-bold text-gray-900 mb-4">Requested loan</p>
            </div>
            @if(isset($requestedLoans) && $requestedLoans->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($requestedLoans as $index => $loanRequest)
                <div class="">
                    {{-- Loan Card 1 --}}
                    <div
                        class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                        {{-- Image Placeholder --}}
                        <div class="w-full h-48 bg-green-600 relative">
                            {{-- Status Badge --}}
                            <div
                                class="absolute top-3 right-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-md font-medium">
                                @if($loanRequest->status == 'pending')
                                Pending
                                @elseif($loanRequest->status == 'approved')
                                Approved
                                @elseif($loanRequest->status == 'rejected')
                                Rejected
                                @endif
                            </div>
                        </div>

                        {{-- Card Content --}}
                        <div class="p-4">
                            {{-- Loan Details --}}
                            <div class="mb-4">
                                <h3 class="text-gray-900 font-semibold text-lg mb-2">
                                    {{ $loanRequest->borrowerProfile->name }}
                                </h3>
                                <div class="space-y-1 text-md text-gray-600">
                                    <p><span class="font-bold">Loan name:</span> {{ $loanRequest->loan_name }}</p>
                                    <p><span class="font-bold">Amount:</span> ${{ $loanRequest->amount }}</p>
                                    <p><span class="font-bold">Interest rate:</span>
                                        {{ $loanRequest->interest_rate }}%
                                    </p>
                                    <p><span class="font-bold">Duration:</span> {{ $loanRequest->duration }} days</p>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class=" -mx-4 -mb-4 p-4">
                                <div class="flex gap-3 justify-start items-center">
                                    @if($loanRequest->status == 'pending')
                                    <form action="{{ route('lender.loan-requests.reject', $loanRequest->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('POST')
                                        <button
                                            class="flex-1 px-4 py-2 border-2 border-green-700 text-green-700 rounded hover:bg-green-700 hover:text-white transition-colors duration-200">
                                            Deny
                                        </button>
                                    </form>
                                    @endif
                                    @if($loanRequest->status == 'pending')
                                    <form action="{{ route('lender.loan-requests.approve', $loanRequest->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('POST')
                                        <button
                                            class="flex-1 px-4 py-2 bg-green-700 border-2 border-green-700 text-white rounded hover:bg-green-800 hover:text-green-700 transition-colors duration-200">
                                            Accept
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center text-gray-500">No requested loans found</div>
            @endif
        </div>


        <!-- section4 loan history -->
        <div id="section4" class="mb-5">
            <div style="width:76rem;"
                class="bg-white rounded-lg shadow-sm py-6 max-w-7xl justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 px-4">Loan History</h2>

                @if($completedLoans->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full bg-white">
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
                            @foreach($completedLoans as $completedLoan)
                            <tr class="hover:bg-gray-50">
                                <td class="py-4 px-4 whitespace-nowrap">{{ $completedLoan->loan_name }}</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    ${{ number_format($completedLoan->amount, 2) }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">{{ $completedLoan->interest_rate }}%</td>
                                <td class="py-4 px-4 whitespace-nowrap">{{ $completedLoan->duration }} months</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $completedLoan->borrowerProfile->user->lastname }}
                                    {{ $completedLoan->borrowerProfile->user->firstname }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    {{ $completedLoan->updated_at->format('M d, Y') }}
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
        </div>

</x-dashboard>