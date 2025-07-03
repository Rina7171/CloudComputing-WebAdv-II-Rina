<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 mx-auto">
            <div class="flex flex-col md:flex-row gap-8 items-center">
                <!-- Left Column with Title and Description -->
                <div class="w-full md:w-1/3">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Your Loan Package</h1>
                    <p class="text-gray-600">View/Update the information for your loan package.</p>
                </div>

                <!-- Right Column with Form -->
                <div class="w-full md:w-2/3">
                    <form action="{{ route('lender.loan-packages.update', $loanPackage->id) }}" method="POST"
                        class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Display validation errors if any -->
                        @if ($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">
                                        Please correct the following errors:
                                    </p>
                                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Loan Name -->
                        <div>
                            <label for="loan_name" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Name</label>
                            <input type="text" name="loan_name" id="loan_name"
                                value="{{ old('loan_name', $loanPackage->name) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter Loan Name" required>
                        </div>

                        <!-- Loan Amount -->
                        <div>
                            <label for="loan_amount" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Amount</label>
                            <input type="number" name="loan_amount" id="loan_amount"
                                value="{{ old('loan_amount', $loanPackage->amount) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter amount in dollars" required>
                        </div>

                        <!-- Interest Rate -->
                        <div>
                            <label for="interest_rate" class="block text-sm font-medium text-gray-700 mb-1">Interest
                                Rate</label>
                            <input type="text" name="interest_rate" id="interest_rate"
                                value="{{ old('interest_rate', $loanPackage->interest_rate) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="e.g., 5" required>
                            <p class="text-xs text-gray-500 mt-1">Enter the percentage without the % symbol</p>
                        </div>

                        <!-- Loan Duration -->
                        <div>
                            <label for="loan_duration" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Duration (In Months)</label>
                            <input type="number" name="loan_duration" id="loan_duration"
                                value="{{ old('loan_duration', $loanPackage->duration) }}"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="e.g., 12" required>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description
                                (Optional)</label>
                            <textarea name="description" id="description" rows="4"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Provide additional details about this loan package">{{ old('description', $loanPackage->description) }}</textarea>
                        </div>

                        <div class="flex justify-end space-x-4 pt-4">
                            <a href="{{ route('lender.dashboard') }}"
                                class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-green-800 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                                Update Loan Package
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-dashboard>