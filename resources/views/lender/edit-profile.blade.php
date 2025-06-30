<x-dashboard>
    <x-nav-bar></x-nav-bar>
    <div class="px-8 mb-8 mt-6">
        <div class="max-w-7xl mx-auto  p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Personal Information</h1>
                <p class="text-gray-600">Update your details below.</p>
            </div>

            <form class="space-y-6">
                <!-- First row: First Name and Occupation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">
                            First Name
                        </label>
                        <input
                            type="text"
                            id="firstName"
                            name="firstName"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="occupation" class="block text-sm font-medium text-gray-700 mb-2">
                            Occupation
                        </label>
                        <input
                            type="text"
                            id="occupation"
                            name="occupation"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Second row: Last Name and Salary range -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">
                            Last Name
                        </label>
                        <input
                            type="text"
                            id="lastName"
                            name="lastName"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="salaryRange" class="block text-sm font-medium text-gray-700 mb-2">
                            Salary range
                        </label>
                        <input
                            type="text"
                            id="salaryRange"
                            name="salaryRange"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Third row: Email and Address -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Address
                        </label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Fourth row: Phone Number and ID Card -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="phoneNumber" class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input
                            type="tel"
                            id="phoneNumber"
                            name="phoneNumber"
                            placeholder="Enter your phone number"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="idCard" class="block text-sm font-medium text-gray-700 mb-2">
                            ID Card
                        </label>
                        <input
                            type="text"
                            id="idCard"
                            name="idCard"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Fifth row: Facebook and Telegram -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="facebook" class="block text-sm font-medium text-gray-700 mb-2">
                            Facebook
                        </label>
                        <input
                            type="text"
                            id="facebook"
                            name="facebook"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="telegram" class="block text-sm font-medium text-gray-700 mb-2">
                            Telegram
                        </label>
                        <input
                            type="text"
                            id="telegram"
                            name="telegram"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center pt-6">
                    <button
                        type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white font-medium py-3 px-8 rounded-md transition duration-200 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>


</x-dashboard>