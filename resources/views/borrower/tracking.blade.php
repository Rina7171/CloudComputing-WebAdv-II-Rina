<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 space-y-8 mx-auto">
            <!-- Intro message -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Borrower Payment Tracking</h1>
                <p class="text-gray-600">Monitor Your Loans Here</p>
            </div>

            <!-- section 1: Overview -->
            <div id="section1"
                class="flex w-full justify-between gap-4 items-stretch bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <div class="flex-1 flex items-center justify-between">
                    <div class="flex-1 inline-flex items-center">
                        <div class="mr-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">
                                {{ $borrowerProfile->telegram ?? auth()->user()->name }}
                            </h2>
                            <p class="text-gray-600">Borrower ID: {{ $borrowerProfile->id }}</p>
                            <p class="text-gray-600">Contact: {{ auth()->user()->email }}</p>
                        </div>

                        <div class="flex-shrink-0">
                            @if($borrowerProfile->profile_pic)
                            <img src="{{ asset('storage/' . $borrowerProfile->profile_pic) }}"
                                onError="this.src='https://avatar.iran.liara.run/public'" alt="Profile"
                                class="w-20 h-20 rounded-lg object-cover">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6 flex justify-between items-center">
                    <div class="inline-flex items-center">
                        <div class="mr-12">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">Your Active Loans</h2>
                            <span class="text-gray-600">You got {{ $loans->sum(function($loan) { 
                                    return $loan->payments->where('status', 'pending')->count(); 
                                }) }} payments pending</span>
                        </div>

                        <div class="flex items-center">
                            <span class="text-4xl font-bold text-gray-900">
                                {{ $loans->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Summary Cards Section -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Loan Summaries</h1>
                <p class="text-gray-600">Overview of all your loans</p>
            </div>

            @foreach($loans as $loan)
            <!-- Loan Block - Repeat for each loan -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm mb-8">
                <div class="flex justify-between items-center mb-4 ">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ $loan->loan_name }} <span class="text-sm text-gray-500">(ID: {{ $loan->id }})</span>
                    </h2>
                    <span
                        class="px-3 py-1 bg-{{ $loan->status === 'active' ? 'green' : ($loan->status === 'completed' ? 'blue' : 'gray') }}-100 
                                 text-{{ $loan->status === 'active' ? 'green' : ($loan->status === 'completed' ? 'blue' : 'gray') }}-800 rounded-full text-sm">
                        {{ ucfirst($loan->status) }}
                    </span>
                </div>

                <!-- Loan Summary Card -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Loan</p>
                        <p class="text-3xl font-bold text-gray-900">${{ number_format($loan->amount, 2) }}</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Repaid</p>
                        <p class="text-3xl font-bold text-green-500">
                            ${{ number_format($loan->payments->where('status', 'paid')->sum('amount'), 2) }}
                        </p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Remaining</p>
                        @if($loan->amount - $loan->payments->where('status', 'paid')->sum('amount') > 0)
                        <p class="text-3xl font-bold text-red-500">
                            ${{ number_format($loan->amount - $loan->payments->where('status', 'paid')->sum('amount'), 2) }}
                        </p>
                        @else
                        <p class="text-3xl font-bold text-green-500">
                            Paid
                        </p>
                        @endif
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Next Due Date</p>
                        <p class="text-3xl font-bold text-gray-900">
                            @php
                            $nextPayment = $loan->payments->where('status', 'pending')->sortBy('due_date')->first();
                            @endphp
                            {{ $nextPayment ? $nextPayment->due_date : 'Paid' }}
                        </p>
                    </div>
                </div>
            </div>



            <!-- Payments Table -->
            <div class="overflow-x-auto mt-6 bg-white rounded-lg border border-gray-200 p-6 shadow-sm mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Schedule</h3>
                <table class="min-w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">No.</th>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">Amount
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">Interest
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">Due Date
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($loan->payments as $index => $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ${{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                ${{ number_format($payment->interest, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $payment->due_date }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($payment->status == 'paid')
                                <span>Complete <span class="text-green-500">✓</span></span>
                                @else
                                <span>On going</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->status == 'pending')
                                <form
                                    action="{{ route('borrower.loans.make-payment', ['loanId' => $loan->id, 'paymentId' => $payment->id]) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-1 border border-green-600 text-green-600 rounded-md hover:bg-green-600 hover:text-white transition-colors">
                                        Mark as done
                                    </button>
                                </form>
                                @else
                                <span class="text-sm text-gray-500">Done</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endforeach

            <!-- No Loans Message -->
            @if($loans->isEmpty())
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm text-center">
                <p class="text-gray-600">You don't have any loans to track.</p>
                <a href="{{ route('borrower.loan-requests.create') }}"
                    class="inline-block px-6 py-2 mt-4 bg-green-600 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                    Apply for a Loan
                </a>
            </div>
            @endif

            <div class="mt-6 flex justify-center">
                <a href="{{ route('borrower.dashboard') }}"
                    class="px-6 py-3 bg-green-800 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</x-dashboard>