<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl px-4 sm:px-6 lg:px-8 py-8 space-y-8 mx-auto">
            <!-- Intro message -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Borrower Payment Tracking</h1>
                <p class="text-gray-600">Monitor Your Loan Here</p>
            </div>
            <!-- section 1: Overview -->
            <div id="section1"
                class="flex w-full justify-between gap-4 items-stretch bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <div class="flex-1 flex items-center justify-between">
                    <div class="flex-1 inline-flex items-center">
                        <div class="mr-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">@YiyiK</h2>
                            <p class="text-gray-600">Borrower ID: 1234567890</p>
                            <p class="text-gray-600">Contact: yiyi@gmail.com</p>
                        </div>

                        <div class="flex-shrink-0">
                            <img src="https://scontent.fpnh12-1.fna.fbcdn.net/v/t39.30808-1/486609156_1698468877733753_8366379834149765621_n.jpg?stp=dst-jpg_s480x480_tt6&_nc_cat=102&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeFfVOZdutetDKeyZ0Qg_SXj3lit5DFvJnreWK3kMW8met388G9-4eZujfhsDZpVrJWZlzYcY-1_-EqXxfXBLTFs&_nc_ohc=ppdsMkes-EoQ7kNvwH4-0F5&_nc_oc=AdmOdWQODYx23UudchL-zfl2NVHjv7wj3LYF85xqyzfwX1nRmPsJ7ag4ouuucRkRhVw&_nc_zt=24&_nc_ht=scontent.fpnh12-1.fna&_nc_gid=diDT2XX-ASnqrFku0c3b2w&oh=00_AfNsR6eNKf6dVDj3txnqtsX0uXPGApkW34pWx0-xq8_h_w&oe=6862EA37"
                                alt="Profile" class="w-20 h-20 rounded-lg object-cover">
                        </div>
                    </div>
                </div>

                <div class="p-6 flex justify-between items-center">
                    <div class="inline-flex items-center">
                        <div class="mr-12">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">Your Active Loans</h2>
                            <span class="text-gray-600">Loan ID: 1234567890</span>
                        </div>

                        <div class="flex items-center">
                            <span class="text-4xl font-bold text-gray-900">3</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- section 2: Current Loans -->
            <div id="section2" class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">

                <!-- Loan Summary Card -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Loan</p>
                        <p class="text-3xl font-bold text-gray-900">$2,000</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Total Repaid</p>
                        <p class="text-3xl font-bold text-green-500">$500</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Remaining</p>
                        <p class="text-3xl font-bold text-red-500">$500</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <p class="text-gray-600 font-medium mb-2">Next Due Date</p>
                        <p class="text-3xl font-bold text-gray-900">April 12, 2025</p>
                    </div>
                </div>

                <!-- Payment Progress Bar -->
                <div class="mb-3">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Payment Progress</span>
                        <span class="text-sm font-medium text-gray-700">50%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full" style="width: 50%"></div>
                    </div>
                </div>
            </div>

            <!-- New section -->
            <div class="w-full mb-4 md:mb-0 text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Weekly Payment Confirmation</h1>
                <p class="text-gray-600">Confirm or mark payment as completed</p>
            </div>

            <!-- section 4: Loan History -->
            <div id="section4" class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Loan List</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    No.</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Amount</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Interest</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Due Date</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Status</th>
                                <th scope="col" class="px-6 py-3 text-left text-sm font-medium text-gray-600">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <!-- Loan row 1 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">1</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$5,000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">23 April 25</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <span>On going</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('borrower.loans.show', 12345) }}"
                                        class="px-4 py-1 border border-green-600 text-green-600 rounded-md hover:bg-green-600 hover:text-white transition-colors">
                                        View Details
                                    </a>
                                </td>
                            </tr>

                            <!-- Loan row 2 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">2</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$5,000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">23 May 25</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <span>Complete <span class="text-green-500">✓</span></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Done
                                </td>
                            </tr>

                            <!-- Loan row 3 -->
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">3</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">$5,000</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">5%</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">23 June 25</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <span>Complete <span class="text-green-500">✓</span></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    Done
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-6 flex justify-center">
                        <a href="#"
                            class="px-6 py-3 bg-green-800 text-white font-medium rounded-md hover:bg-green-700 transition-colors">
                            View more
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-footer></x-footer>
</x-dashboard>