<style>
    .custom-bg {
        background-color: #D9D9D9;
    }
</style>
<div class="bg-white rounded-lg shadow-sm py-6 max-w-7xl justify-center items-center mx-auto border-2 border-gray-200  overflow-hidden">
    <h2 class="px-8 text-xl font-semibold text-gray-900 mb-6">Loan List</h2>

    <!-- Table -->
    <div class="max-w-7xl">
        <table class="w-full px-8">
            <thead>
                <tr class="custom-bg text-left">
                    <th class="text-left text-sm font-medium text-gray-600">No.</th>
                    <th class="text-left text-sm font-medium text-gray-600">Amount</th>
                    <th class="text-left text-sm font-medium text-gray-600">Interest</th>
                    <th class="text-left text-sm font-medium text-gray-600">due date</th>
                    <th class="text-left text-sm font-medium text-gray-600">Status</th>
                    <th class="text-left text-sm font-medium text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="loan-table-body" class="px-6">
                <!-- Javascript dak rows jol ng -->
            </tbody>
        </table>
    </div>

    <!-- View More Button -->
    <div class="flex justify-center mt-6">
        <button id="view-more-btn"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
            View more
        </button>
    </div>
</div>

<!-- js sample loan data of section2, when implement with backend this will come from api -->
<script>
    const allLoans = [{
            no: 1,
            amount: '$5,000',
            interest: '5%',
            dueDate: '23 April 25',
            status: 'On going',
            action: 'on going'
        },
        {
            no: 2,
            amount: '$5,000',
            interest: '5%',
            dueDate: '23 April 25',
            status: 'On going',
            action: 'on going'
        },
        {
            no: 3,
            amount: '$5,000',
            interest: '5%',
            dueDate: '23 April 25',
            status: 'On going',
            action: 'on going'
        },
        {
            no: 4,
            amount: '$3,500',
            interest: '4.5%',
            dueDate: '15 May 25',
            status: 'Pending',
            action: 'Review'
        },
        {
            no: 5,
            amount: '$7,200',
            interest: '5.5%',
            dueDate: '30 May 25',
            status: 'Approved',
            action: 'Sign'
        },
        {
            no: 6,
            amount: '$4,800',
            interest: '4.8%',
            dueDate: '12 June 25',
            status: 'On going',
            action: 'Pay'
        },
        {
            no: 7,
            amount: '$6,100',
            interest: '5.2%',
            dueDate: '25 June 25',
            status: 'Completed',
            action: 'View'
        },
        {
            no: 8,
            amount: '$2,900',
            interest: '4.2%',
            dueDate: '08 July 25',
            status: 'On going',
            action: 'Done'
        },
        {
            no: 9,
            amount: '$8,500',
            interest: '6.0%',
            dueDate: '20 July 25',
            status: 'Under Review',
            action: 'Wait'
        },
        {
            no: 10,
            amount: '$3,200',
            interest: '4.7%',
            dueDate: '05 Aug 25',
            status: 'On going',
            action: 'Done'
        }
    ];

    let currentlyShown = 0;
    const itemsPerLoad = 3;

    function createTableRow(loan) {
        return `
                <tr class="text-center border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">${loan.no}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">${loan.amount}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">${loan.interest}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">${loan.dueDate}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-6 py-1 text-xs rounded-full ${getStatusColor(loan.status)}">
                            ${loan.status}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-600">${loan.action}</td>
                </tr>
            `;
    }

    function getStatusColor(status) {
        const colors = {
            'On going': 'bg-blue-100 text-blue-800',
            'Pending': 'bg-yellow-100 text-yellow-800',
            'Approved': 'bg-green-100 text-green-800',
            'Completed': 'bg-gray-100 text-gray-800',
            'Under Review': 'bg-purple-100 text-purple-800'
        };
        return colors[status] || 'bg-gray-100 text-gray-800';
    }

    function loadMoreItems() {
        const tableBody = document.getElementById('loan-table-body');
        const viewMoreBtn = document.getElementById('view-more-btn');

        // Calculate how many items to show next
        const nextItems = allLoans.slice(currentlyShown, currentlyShown + itemsPerLoad);

        // Add new rows to the table
        nextItems.forEach(loan => {
            tableBody.innerHTML += createTableRow(loan);
        });

        currentlyShown += nextItems.length;

        // Hide button if all items are shown
        if (currentlyShown >= allLoans.length) {
            viewMoreBtn.style.display = 'none';
        }
    }

    // Initialize with first batch of items
    document.addEventListener('DOMContentLoaded', function() {
        loadMoreItems();

        // Add click event to view more button
        document.getElementById('view-more-btn').addEventListener('click', loadMoreItems);
    });
</script>