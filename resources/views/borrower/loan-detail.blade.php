<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row gap-4 max-w-6xl mx-auto">
            <!-- Loan Information Column -->
            <div class="w-full md:w-1/2 bg-green-800 rounded-lg p-12">
                <h2 class="text-3xl text-white font-bold mb-8">Loan Information</h2>

                <div class="mb-6">
                    <label for="loanName" class="block text-white mb-2">Loan Name</label>
                    <input type="text" id="loanName" class="w-full px-3 py-2 rounded" value="Car Loan">
                </div>

                <div class="mb-6">
                    <label for="amount" class="block text-white mb-2">Amount</label>
                    <input type="text" id="amount" class="w-full px-3 py-2 rounded" value="800">
                </div>

                <div class="mb-6">
                    <label for="interestRate" class="block text-white mb-2">Interest Rate</label>
                    <input type="text" id="interestRate" class="w-full px-3 py-2 rounded" value="3%">
                </div>

                <div class="mb-6">
                    <label for="duration" class="block text-white mb-2">Duration</label>
                    <input type="text" id="duration" class="w-full px-3 py-2 rounded" value="10 weeks">
                </div>
            </div>

            <!-- Your Information Column -->
            <div class="w-full md:w-1/2 bg-gray-200 rounded-lg p-12">
                <h2 class="text-3xl font-bold mb-8">Your Information</h2>

                <div class="mb-6">
                    <label for="firstName" class="block text-gray-700 mb-2">First Name</label>
                    <input type="text" id="firstName" class="w-full px-3 py-2 border rounded" value="Sotheara">
                </div>

                <div class="mb-6">
                    <label for="lastName" class="block text-gray-700 mb-2">Last Name</label>
                    <input type="text" id="lastName" class="w-full px-3 py-2 border rounded" value="Thun">
                </div>

                <div class="mb-6">
                    <label for="contact" class="block text-gray-700 mb-2">Contact</label>
                    <input type="text" id="contact" class="w-full px-3 py-2 border rounded" value="085694900">
                </div>

                <div class="mb-6">
                    <label for="purpose" class="block text-gray-700 mb-2">Purpose</label>
                    <input type="text" id="purpose" class="w-full px-3 py-2 border rounded" value="Start a business">
                </div>

                <div class="mt-10 flex justify-center">
                    <button class="bg-green-800 hover:bg-green-900 text-white font-medium py-2 px-6 rounded">
                        Submit Request
                    </button>
                </div>
            </div>
        </div>
    </div>

    <x-footer></x-footer>
</x-dashboard>