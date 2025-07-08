<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-4 max-w-6xl mx-auto">
            <!-- Loan Information Column -->
            <div class="w-full md:w-1/2 bg-green-800 rounded-lg p-12">
                <h2 class="text-3xl text-white font-bold mb-8">Loan Information</h2>

                @if(isset($loanPackage))
                <form action="{{ route('borrower.loans.send-request', $loanPackage->id) }}" method="POST">
                    @csrf

                    <!-- Display validation errors if any -->
                    @if ($errors->any())
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                        <p class="font-bold">Please fix the following errors:</p>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-6">
                        <label for="loanName" class="block text-white mb-2">Loan Name</label>
                        <input type="text" id="loanName" name="name" class="w-full px-3 py-2 rounded"
                            value="{{ old('name', $loanPackage->name) }}">
                    </div>

                    <div class="mb-6">
                        <label for="amount" class="block text-white mb-2">Amount</label>
                        <input type="number" step="0.01" id="amount" name="amount" class="w-full px-3 py-2 rounded"
                            value="{{ old('amount', $loanPackage->amount) }}">
                    </div>

                    <div class="mb-6">
                        <label for="interestRate" class="block text-white mb-2">Interest Rate</label>
                        <input type="text" id="interestRate" name="interest_rate" class="w-full px-3 py-2 rounded"
                            value="{{ old('interest_rate', $loanPackage->interest_rate) }}">
                    </div>

                    <div class="mb-6">
                        <label for="duration" class="block text-white mb-2">Duration</label>
                        <input type="number" id="duration" name="duration" class="w-full px-3 py-2 rounded"
                            value="{{ old('duration', $loanPackage->duration) }}">
                    </div>

                    <div class="mb-6">
                        <label for="purpose" class="block text-white mb-2">Purpose <span
                                class="text-red-300">*</span></label>
                        <textarea id="purpose" name="purpose" class="w-full px-3 py-2 rounded" rows="4"
                            required>{{ old('purpose') }}</textarea>
                        <p class="text-sm text-gray-300 mt-1">Please explain why you need this loan</p>
                    </div>

                    <div class="mb-6">
                        <button type="submit" class="bg-white text-green-800 px-4 py-2 rounded hover:bg-gray-100">
                            Submit Request
                        </button>
                    </div>
                </form>
                @endif
            </div>

            <!-- Your Information Column -->
            <div class="w-full md:w-1/2 bg-gray-200 rounded-lg p-12">
                <h2 class="text-3xl font-bold mb-8">Your Information</h2>

                <div class="mb-6">
                    <label for="firstName" class="block text-gray-700 mb-2">First Name</label>
                    <input type="text" id="firstName" class="w-full px-3 py-2 border rounded"
                        value="{{ explode(' ', auth()->user()->firstname)[0] ?? auth()->user()->firstname }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="lastName" class="block text-gray-700 mb-2">Last Name</label>
                    <input type="text" id="lastName" class="w-full px-3 py-2 border rounded"
                        value="{{ auth()->user()->lastname }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="contact" class="block text-gray-700 mb-2">Contact</label>
                    <input type="text" id="contact" class="w-full px-3 py-2 border rounded"
                        value="{{ $borrowerProfile->phone_number }}" readonly>
                </div>

                <div class="mb-6">
                    <label for="telegram" class="block text-gray-700 mb-2">Telegram</label>
                    <div class="flex max-w-28 items-center border-2 border-blue-300 rounded-md py-1 px-2">
                        <i class="fa-brands fa-telegram text-blue-400 mr-2"></i>
                        <p class="text-blue-400">{{ $borrowerProfile->telegram }}</p>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="address" class="block text-gray-700 mb-2">Address</label>
                    <div class="flex items-center">
                        <input type="text" id="address" class="w-full px-3 py-2 border rounded"
                            value="{{ $borrowerProfile->address }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard>