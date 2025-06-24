<x-dashboard>

    <!-- navigation -->
    <x-navbar></x-navbar>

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