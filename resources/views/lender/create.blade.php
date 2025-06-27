<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 mx-auto">
            <div class="flex flex-col md:flex-row gap-8 items-center">
                <!-- Left Column with Title and Description -->
                <div class="w-full md:w-1/3">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Loan Package Form</h1>
                    <p class="text-gray-600">Please provide the necessary information to drop your loan package.</p>
                </div>

                <!-- Right Column with Form -->
                <div class="w-full md:w-2/3">
                    <form action="#" method="POST" class="space-y-6">
                        @csrf

                        <!-- Loan Name -->
                        <div>
                            <label for="loan_name" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Name</label>
                            <input type="text" name="loan_name" id="loan_name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter Loan Name" required>
                        </div>

                        <!-- Loan Amount -->
                        <div>
                            <label for="loan_amount" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Amount</label>
                            <input type="number" name="loan_amount" id="loan_amount"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Enter amount in dollars" required>
                        </div>

                        <!-- Interest Rate -->
                        <div>
                            <label for="interest_rate" class="block text-sm font-medium text-gray-700 mb-1">Interest
                                Rate</label>
                            <input type="text" name="interest_rate" id="interest_rate"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="e.g., 5%" required>
                        </div>

                        <!-- Loan Duration -->
                        <div>
                            <label for="loan_duration" class="block text-sm font-medium text-gray-700 mb-1">Loan
                                Duration</label>
                            <input type="number" name="loan_duration" id="loan_duration"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="e.g., 12" required>
                        </div>

                        <!-- Interval -->
                        <div>
                            <label for="interval" class="block text-sm font-medium text-gray-700 mb-1">Interval</label>
                            <select name="interval" id="interval"
                                class="w-auto px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="" disabled selected>Choose</option>
                                <option value="weekly">Weekly</option>
                                <option value="biweekly">Bi-weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>

                        <div class="flex justify-end space-x-4 pt-4">
                            <a href="#"
                                class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </a>
                            <button type="submit"
                                class="px-6 py-2 bg-green-800 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                                Submit Application
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-footer></x-footer>
</x-dashboard>