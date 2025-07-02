<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-4 max-w-6xl mx-auto">
            <!-- Loan Information Column -->
            <div class="w-full md:w-1/2 bg-green-800 rounded-lg p-12">
                <h2 class="text-3xl text-white font-bold mb-8">Loan Information</h2>

                @if(isset($loanRequest))
                <form action="{{ route('borrower.loan-requests.update', $loanRequest->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label for="loanName" class="block text-white mb-2">Loan Name</label>
                        <input type="text" id="loanName" name="loan_name" class="w-full px-3 py-2 rounded"
                            value="{{ old('loan_name', $loanRequest->loan_name) }}">
                    </div>

                    <div class="mb-6">
                        <label for="amount" class="block text-white mb-2">Amount</label>
                        <input type="number" step="0.01" id="amount" name="amount" class="w-full px-3 py-2 rounded"
                            value="{{ old('amount', $loanRequest->amount) }}">
                    </div>

                    <div class="mb-6">
                        <label for="interestRate" class="block text-white mb-2">Interest Rate</label>
                        <input type="text" id="interestRate" name="interest_rate" class="w-full px-3 py-2 rounded"
                            value="{{ old('interest_rate', $loanRequest->interest_rate) }}">
                    </div>

                    <div class="mb-6">
                        <label for="duration" class="block text-white mb-2">Duration</label>
                        <input type="number" id="duration" name="duration" class="w-full px-3 py-2 rounded"
                            value="{{ old('duration', $loanRequest->duration) }}">
                    </div>

                    @if($loanRequest->status === 'pending')
                    <div class="mt-6">
                        <button type="submit" class="bg-white text-green-800 px-4 py-2 rounded hover:bg-gray-100">
                            Update Request
                        </button>
                    </div>
                    @endif
                </form>
                @elseif(isset($loan))
                <div class="mb-6">
                    <label class="block text-white mb-2">Loan Name</label>
                    <input type="text" class="w-full px-3 py-2 rounded" value="{{ $loan->loan_name }}" readonly>
                </div>

                <div class="mb-6">
                    <label class="block text-white mb-2">Amount</label>
                    <input type="text" class="w-full px-3 py-2 rounded" value="{{ $loan->amount }}" readonly>
                </div>

                <div class="mb-6">
                    <label class="block text-white mb-2">Interest Rate</label>
                    <input type="text" class="w-full px-3 py-2 rounded" value="{{ $loan->interest_rate }}%" readonly>
                </div>

                <div class="mb-6">
                    <label class="block text-white mb-2">Duration</label>
                    <input type="text" class="w-full px-3 py-2 rounded" value="{{ $loan->duration }} months" readonly>
                </div>
                @endif
            </div>

            <!-- Your Information Column -->
            <div class="w-full md:w-1/2 bg-gray-200 rounded-lg p-12">
                <h2 class="text-3xl font-bold mb-8">Your Information</h2>

                <div class="mb-6">
                    <label for="firstName" class="block text-gray-700 mb-2">First Name</label>
                    <input type="text" id="firstName" class="w-full px-3 py-2 border rounded"
                        value="{{ explode(' ', auth()->user()->name)[0] ?? auth()->user()->name }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="lastName" class="block text-gray-700 mb-2">Last Name</label>
                    <input type="text" id="lastName" class="w-full px-3 py-2 border rounded"
                        value="{{ explode(' ', auth()->user()->name)[1] ?? '' }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="contact" class="block text-gray-700 mb-2">Contact</label>
                    <input type="text" id="contact" class="w-full px-3 py-2 border rounded"
                        value="{{ $borrowerProfile->phone_number }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="purpose" class="block text-gray-700 mb-2">Purpose</label>
                    <input type="text" id="purpose" class="w-full px-3 py-2 border rounded"
                        value="{{ isset($loanRequest) ? $loanRequest->purpose : (isset($loan->loanRequest) ? $loan->loanRequest->purpose : 'N/A') }}"
                        readonly>
                </div>

                <div class="mt-10 flex justify-center">
                    @if(isset($loanRequest) && $loanRequest->status === 'pending')
                    <form action="{{ route('borrower.loan-requests.destroy', $loanRequest->id) }}" method="POST"
                        class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-800 hover:bg-red-900 text-white font-medium py-2 px-6 rounded">
                            Cancel Request
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>


</x-dashboard>