<x-dashboard>

    <!-- navigation -->
    <nav class="mb-12 bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <!-- Logo -->
            <div class="flex items-center">
                <div class=" mr-2 w-6 h-6 bg-green-600 rounded-full flex items-center justify-center">
                </div>
                <span class="ml-2 text-lg font-bold text-gray-900">Borrower Portal</span>
            </div>

            <!-- Navigation Links -->
            <div class=" sm:block ">
                <div class="flex gap-4 items-center">
                    <a href="#" class="text-gray-700 hover:text-gray-900 font-medium">Loan List</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 font-medium">Tracking</a>
                    <a href="#" class="text-gray-700 hover:text-gray-900 font-medium">Loan History</a>
                    <!-- Profile Avatar -->
                    <div class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center cursor-pointer hover:bg-gray-700">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- main content -->
    <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- section 1 -->
        <div id="section1" class="flex flex-row w-full sm:flex-col px-4 items-center justify-between ">
            <!-- first div -->
            <div class="flex-1 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex flex-row justify-between items-center">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Your Active Loan</h2>
                    <span class="text-gray-600">Active package remaining</span>
                </div>

                <div class="flex items-center">
                    <span class="text-4xl font-bold text-gray-900">3</span>
                </div>
            </div>

            <!-- second div -->
            <div class="flex-1 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex items-center justify-between">
                <div class="flex-1">
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">@YiyiK</h2>
                    <p class="text-gray-600">Review your last borrower</p>
                </div>
                <div class="flex-shrink-0">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=80&h=80&fit=crop&crop=face"
                        alt="Profile"
                        class="w-20 h-20 rounded-lg object-cover">
                </div>
            </div>
        </div>

        <!-- section 2 loan list -->
        <div id="section2"></div>

        <!-- section3 loan package view -->
        <div id="section3"></div>

        <!-- section4 loan history -->
        <div id="section4"></div>


    </div>

    <!-- <x-footer></x-footer> -->
</x-dashboard>