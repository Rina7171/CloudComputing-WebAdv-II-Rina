<x-dashboard>
    <x-nav-bar></x-nav-bar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 space-y-8 mx-auto">
            <!-- Intro message -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Lender Payment Tracking</h1>
                <p class="text-gray-600">Monitor you loan here</p>
            </div>

            <!-- Borrower Information Card -->
            <div class="bg-green-100 rounded-lg p-6">
                <div class="flex justify-between">
                    <div>
                        <h2 class="text-lg font-semibold">{{ $loan->borrowerProfile->firstname }}
                            {{ $loan->borrowerProfile->lastname }} - Borrower ID: #{{ $loan->borrowerProfile->id }}
                        </h2>
                        <p class="text-sm text-gray-600">Contact: {{ $loan->borrowerProfile->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Loan ID: #{{ $loan->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Loan Summary Card -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Loan</p>
                        <p class="text-3xl font-bold text-gray-900">${{ $loan->amount }}</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Repaid</p>
                        <p class="text-3xl font-bold text-green-500">
                            ${{ number_format($loan->payments->where('status', 'paid')->sum('amount'), 2) }}
                        </p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Remaining</p>
                        <p class="text-3xl font-bold text-red-500">
                            ${{ number_format($loan->amount - $loan->payments->where('status', 'paid')->sum('amount'), 2) }}
                        </p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Next Due Date</p>
                        <p class="text-3xl font-bold text-gray-900">
                            @php
                            $nextPayment = $loan->payments->where('status',
                            'pending')->sortBy('due_date')->first();
                            @endphp
                            {{ $nextPayment->due_date }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Weekly Payment Confirmation -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Weekly Payment Confirmation</h1>
                <p class="text-gray-600">Confirm or mark payments as complete</p>
            </div>

            <!-- Loan List Table -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Loan List</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Week</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Interest</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Due date</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Action</th>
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
                                    <button type="submit"
                                        class="px-4 py-1 border border-rose-500 text-rose-500 rounded-md hover:bg-rose-500 hover:text-white transition-colors">
                                        Not yet Paid
                                    </button>
                                    @else
                                    <span class="text-sm text-gray-500">Done</span>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 flex justify-center">
                        <button
                            class="px-6 py-3 bg-green-800 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                            View more
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loan Details Lender Modal -->
    @include('lender.loan-details-modal')




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('loan-details-modal');
            const closeModalButton = document.getElementById('close-modal');
            const viewDetailsButton = document.getElementById('view-loan-details');

            // Open modal with loan details
            viewDetailsButton.addEventListener('click', function() {
                // Pre-fill with dummy data
                document.getElementById('modal-loan-name').textContent = "Business Expansion Loan";
                document.getElementById('modal-amount').textContent = "$250,000";
                document.getElementById('modal-interest-rate').textContent = "5%";
                document.getElementById('modal-duration').textContent = "36 months";

                // Show modal
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });

            // Close modal
            closeModalButton.addEventListener('click', function() {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            });

            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            });

            // Close using Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            });
        });
    </script>
</x-dashboard>