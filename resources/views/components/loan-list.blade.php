<div style="width:76rem;"
    class="py-6 bg-white rounded-lg shadow-sm   justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
    <h2 class="px-8 text-xl font-semibold text-gray-900 mb-6">{{ $title ?? 'Loan List' }}</h2>

    <!-- Table -->
    <div>
        <table class="w-full px-8">
            <thead>
                <tr style="background-color: #D9D9D9" class="custom-bg text-left py-3">
                    <th class="text-center py-3  text-sm font-medium text-gray-600">No.</th>
                    <th class="text-center text-sm font-medium t ext-gray-600">Amount</th>
                    <th class="text-center text-sm font-medium text-gray-600">Interest</th>
                    <th class="text-center text-sm font-medium text-gray-600">due date</th>
                    <th class="text-center text-sm font-medium text-gray-600">Status</th>
                    <th class="text-center text-sm font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="px-6">
                @if(isset($loans) && $loans->count() > 0)
                @foreach($loans as $index => $loan)
                <tr class="text-center border-b border-gray-100 hover:bg-gray-100 cursor-pointer" href="#">
                    <td class=" px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">${{ number_format($loan->amount, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $loan->interest_rate }}%</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @php
                        $nextPayment = $loan->payments->where('status', 'pending')->sortBy('due_date')->first();
                        @endphp
                        {{ $nextPayment ? $nextPayment->due_date : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-6 py-1 text-xs rounded-full 
                                {{ $loan->status === 'active' ? 'bg-blue-100 text-blue-800' : 
                                   ($loan->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                   ($loan->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                   'bg-gray-100 text-gray-800')) }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-600">
                        <form action="{{ route('borrower.loans.track', $loan) }}" method="GET">
                            <button type="submit"
                                class="text-blue-600 hover:text-blue-500 border-2 border-blue-600 bg-blue-100 font-bold rounded-md px-4 py-2">
                                View
                            </button>
                        </form>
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