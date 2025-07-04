<nav class="bg-white border-b border-gray-200 px-6 py-4">
    <div class="flex items-center justify-between max-w-7xl mx-auto">
        <!-- Logo -->
        <div class="flex items-center">
            <a href="{{ route('borrower.dashboard') }}">
                <div class=" mr-2 w-6 h-6 bg-green-600 rounded-full flex items-center justify-center">
                </div>
            </a>
            <span class="ml-2 text-lg font-bold text-gray-900">Borrower Portal</span>
        </div>

        <!-- Navigation Links -->
        <div class=" sm:block ">
            <div class="flex gap-4 items-center">
                <a href="#section2" class="text-gray-700 hover:text-gray-900 font-medium">Loan List</a>
                <a href="{{ route('borrower.loans.track') }}"
                    class="text-gray-700 hover:text-gray-900 font-medium">Tracking</a>
                <a href="#section4" class="text-gray-700 hover:text-gray-900 font-medium">Loan History</a>
                <!-- Profile Avatar -->
                <a href="{{ route('borrower.profile') }}">
                    <div
                        class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-700">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </a>

            </div>
        </div>
    </div>
</nav>