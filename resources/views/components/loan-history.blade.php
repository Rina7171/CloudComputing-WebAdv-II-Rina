<div style="width:76rem;"
    class="bg-white rounded-lg shadow-sm py-6 max-w-7xl justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 px-4">Loan History</h2>

    @if($completedLoans->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full bg-white">
            <thead class="bg-gray-100">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                        Loan Name</th>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                        Amount</th>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                        Interest Rate</th>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                        Duration</th>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                        Lender</th>
                    <th class="py-3 px-4 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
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
                        {{ $completedLoan->lenderProfile->user->lastname }}
                        {{ $completedLoan->lenderProfile->user->firstname }}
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
<!-- js sample loan data of section4, when implement with backend this will come from api -->