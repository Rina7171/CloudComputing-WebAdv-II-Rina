<div id="loan-details-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <!-- Modal panel -->
        <div
            class="inline-block align-bottom rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full">
            <!-- Close button -->
            <div class="absolute top-0 right-0 pt-4 pr-4">
                <button type="button" class="text-white hover:text-gray-200 focus:outline-none" id="close-modal">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal content - Full green background -->
            <div class="bg-green-800 p-12 rounded-lg">
                <h3 class="text-4xl font-bold text-white mb-8" id="modal-title">
                    Loan Information
                </h3>

                <!-- Loan Name -->
                <div class="mb-8">
                    <div class="flex items-start">
                        <div class="w-1/4 text-[#a8ffa8] font-bold">Loan Name:</div>
                        <div class="w-3/4 relative">
                            <div class="absolute border-l-4 border-[#a8ffa8] inset-0 bg-green-700 rounded-sm"></div>
                            <div class="relative z-10 pl-4 py-1 text-white font-bold" id="modal-loan-name">Business
                                Expansion Loan
                            </div>
                        </div>
                    </div>
                    <div class="h-px bg-white mt-2"></div>
                </div>

                <!-- Amount -->
                <div class="mb-8">
                    <div class="flex items-start">
                        <div class="w-1/4 text-[#a8ffa8] font-bold">Amount:</div>
                        <div class="w-3/4 relative">
                            <div class="absolute border-l-4 border-[#a8ffa8] inset-0 bg-green-700 rounded-sm"></div>
                            <div class="relative z-10 pl-4 py-1 text-white font-bold" id="modal-amount">$250,000
                            </div>
                        </div>
                    </div>
                    <div class="h-px bg-white mt-2"></div>
                </div>

                <!-- Interest Rate -->
                <div class="mb-8">
                    <div class="flex items-start">
                        <div class="w-1/4 text-[#a8ffa8] font-bold">Interest rate:</div>
                        <div class="w-3/4 relative">
                            <div class="absolute border-l-4 border-[#a8ffa8] inset-0 bg-green-700 rounded-sm"></div>
                            <div class="relative z-10 pl-4 py-1 text-white font-bold" id="modal-interest-rate">5%
                            </div>
                        </div>
                    </div>
                    <div class="h-px bg-white mt-2"></div>
                </div>

                <!-- Duration -->
                <div class="mb-4">
                    <div class="flex items-start">
                        <div class="w-1/4 text-[#a8ffa8] font-bold">Duration:</div>
                        <div class="w-3/4 relative">
                            <div class="absolute border-l-4 border-[#a8ffa8] inset-0 bg-green-700 rounded-sm"></div>
                            <div class="relative z-10 pl-4 py-1 text-white font-bold" id="modal-duration">36 months
                            </div>
                        </div>
                    </div>
                    <div class="h-px bg-white mt-2"></div>
                </div>
            </div>
        </div>
    </div>
</div>