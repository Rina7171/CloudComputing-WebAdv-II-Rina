<x-dashboard>
    <x-nav-bar></x-nav-bar>
    <!-- main content -->
    <div class="px-8 mb-10 mt-6">
        <!-- section 1 -->
        <div id="section1" class="flex flex-row items-center justify-center space-x-8 mb-8 ">
            <!-- First div -->
            <div style="width:32rem; height:12rem; gap:8rem; margin-right:150px"
                class="mr-6 bg-white rounded-lg border border-gray-200 shadow-sm flex flex-row justify-center items-center p-4">

                <div>
                    <h1 class="text-3xl font-semibold text-gray-900 mb-3">Your Active Loan</h1>
                    <span class="text-gray-600 text-sm">Active package remaining</span>
                </div>

                <div>
                    <span class="text-5xl font-bold text-gray-900 ">{{ $activeLoanPackages->count() }}</span>
                </div>
            </div>

            <!-- Second div -->

            <div style="width:32rem; height:12rem; gap:4rem"
                class="w-64 h-48 bg-white rounded-lg border border-gray-200 p-6 shadow-sm flex items-center justify-center">
                <div>
                    <a href="/lender/rate-borrower">
                        <h2 class="text-4xl font-bold text-gray-900 mb-3 underline">
                            {{ auth()->user()->lastname }} {{ auth()->user()->firstname }}
                        </h2>
                    </a>
                    <p class="text-gray-600 text-sm">Review your last borrower</p>
                </div>

                <div style="width:8rem; height:8rem">
                    <img src="https://avatar.iran.liara.run/public" alt="image"
                        class="object-fit-cover w-full h-full rounded-sm">
                </div>

            </div>
        </div>
        <!-- section 2a drop loan here -->
        <div id="section2a" style="width:76rem;"
            class="bg-white rounded-lg shadow-sm p-2 mb-10 flex flex-row justify-between items-center mx-auto border-2 border-gray-200  overflow-hidden">
            <div class="w-52 h-40 ml-12">
                <img src="/images/image.png" alt="piggybank">
            </div>

            <div class="flex flex-col items-center justify-center">
                <a href="/lender/create-loan-package" class="flex flex-col items-center">
                    <div
                        class="w-12 h-12 bg-green-700 rounded-lg flex items-center justify-center mb-4 hover:bg-green-800 hover:scale-105 transition-all duration-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                </a>
                <h1 class="text-gray-600 text-sm">Drop your package Here</h1>
            </div>

            <div class="w-52 h-40 mr-12">
                <img src="/images/image.png" alt="piggybank">
            </div>
        </div>

        <!-- section 2 loan list -->
        <div id="section2" class="mb-10">
            <x-loan-list>
                Loan List
            </x-loan-list>
        </div>


        <!-- section3 loan package view -->
        <div id="section3" style=" width:79rem;" class=" mx-auto px-6 mt-6 mb-10">
            <div class="text-left mb-8">
                <p class="text-3xl font-bold text-gray-900 mb-4">Requested loan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Loan Card 1 --}}
                <div
                    class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    {{-- Image Placeholder --}}
                    <div class="w-full h-48 bg-green-600 relative">
                        {{-- Status Badge --}}
                        <div
                            class="absolute top-3 right-3 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                            Pending
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4">
                        {{-- Loan Details --}}
                        <div class="mb-4">
                            <h3 class="text-gray-900 font-semibold text-lg mb-2">John Doe</h3>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p><span class="font-medium">Loan name:</span> Business expansion</p>
                                <p><span class="font-medium">Amount:</span> $15,000</p>
                                <p><span class="font-medium">Interest rate:</span> 10%</p>
                                <p><span class="font-medium">Duration:</span> 1 day ago</p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class=" -mx-4 -mb-4 p-4">
                            <div class="flex gap-3">
                                <button
                                    class="flex-1 px-4 py-2 border-2 border-green-700 text-green-700 rounded hover:bg-green-700 hover:text-white transition-colors duration-200">
                                    Deny
                                </button>
                                <button
                                    class="flex-1 px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800 hover:text-green-700 transition-colors duration-200">
                                    Accept
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Loan Card 2 --}}
                <div
                    class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    {{-- Image Placeholder --}}
                    <div class="w-full h-48 bg-green-600 relative">
                        {{-- Status Badge --}}
                        <div
                            class="absolute top-3 right-3 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                            Pending
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4">
                        {{-- Loan Details --}}
                        <div class="mb-4">
                            <h3 class="text-gray-900 font-semibold text-lg mb-2">Jane Smith</h3>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p><span class="font-medium">Loan name:</span> Business expansion</p>
                                <p><span class="font-medium">Amount:</span> $15,000</p>
                                <p><span class="font-medium">Interest rate:</span> 10%</p>
                                <p><span class="font-medium">Duration:</span> 1 day ago</p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class=" -mx-4 -mb-4 p-4">
                            <div class="flex gap-3">
                                <button
                                    class="flex-1 px-4 py-2 border-2 border-green-700 text-green-700 rounded hover:bg-green-700 hover:text-white transition-colors duration-200">
                                    Deny
                                </button>
                                <button
                                    class="flex-1 px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800 hover:text-green-700 transition-colors duration-200">
                                    Accept
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Loan Card 3 --}}
                <div
                    class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                    {{-- Image Placeholder --}}
                    <div class="w-full h-48 bg-green-600 relative">
                        {{-- Status Badge --}}
                        <div
                            class="absolute top-3 right-3 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                            Pending
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-4">
                        {{-- Loan Details --}}
                        <div class="mb-4">
                            <h3 class="text-gray-900 font-semibold text-lg mb-2">Mike Johnson</h3>
                            <div class="space-y-1 text-sm text-gray-600">
                                <p><span class="font-medium">Loan name:</span> Business expansion</p>
                                <p><span class="font-medium">Amount:</span> $15,000</p>
                                <p><span class="font-medium">Interest rate:</span> 10%</p>
                                <p><span class="font-medium">Duration:</span> 1 day ago</p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class=" -mx-4 -mb-4 p-4">
                            <div class="flex gap-3">
                                <button
                                    class="flex-1 px-4 py-2 border-2 border-green-700 text-green-700 rounded hover:bg-green-700 hover:text-white transition-colors duration-200">
                                    Deny
                                </button>
                                <button
                                    class="flex-1 px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800 hover:text-green-700 transition-colors duration-200">
                                    Accept
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>




        <!-- section4 loan history -->
        <div id="section4" class="mb-5">
            <x-loan-history>
                Loan History
            </x-loan-history>
        </div>






</x-dashboard>