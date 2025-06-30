<div style="width:76rem;" class="bg-white rounded-lg shadow-sm py-6 max-w-7xl justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
    <h2 class="px-8 text-xl font-semibold text-gray-900 mb-6">Loan History</h2>

    <!-- Table -->
    <div class="max-w-7xl">
        <table class="w-full px-8">
            <thead>
                <tr class="custom-bg text-center">
                    <th class="text-center py-3 text-sm font-medium text-gray-600">Loan ID</th>
                    <th class="text-center text-sm font-medium text-gray-600">Loan Amount</th>
                    <th class="text-center text-sm font-medium text-gray-600">Interest Rate</th>
                    <th class="text-center text-sm font-medium text-gray-600">Payment Due</th>
                    <th class="text-center text-sm font-medium text-gray-600">Current Status</th>
                    <th class="text-center text-sm font-medium text-gray-600">Required Actions</th>
                </tr>
            </thead>
            <tbody id="loan-table-body">
                <!-- JavaScript will populate rows here -->
            </tbody>
        </table>
    </div>

    <!-- View More Button -->
    <div class="flex justify-center mt-6">
        <button id="view-more-btn"
            class="bg-red-600  text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
            No loan history available
        </button>
    </div>
</div>
<!-- js sample loan data of section4, when implement with backend this will come from api -->