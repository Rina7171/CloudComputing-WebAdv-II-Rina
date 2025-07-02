<x-dashboard>
    <x-navbar></x-navbar>
    <div class="px-8 mb-8 mt-6">
        <div class="max-w-7xl mx-auto p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Personal Information</h1>
                <p class="text-gray-600">Update your details below.</p>
            </div>

            <form action="{{ route('borrower.update-profile') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf
                @method('PUT')

                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Profile Image Upload -->
                <div class="mb-6">
                    <label for="profile_pic" class="block text-sm font-medium text-gray-700 mb-2">
                        Profile Picture
                    </label>
                    <div class="flex items-center">
                        <div class="mr-4">
                            @if($borrowerProfile->profile_pic)
                            <img src="{{ asset('storage/' . $borrowerProfile->profile_pic) }}" alt="Current profile"
                                class="w-20 h-20 rounded-full object-cover">
                            @else
                            <div
                                class="w-20 h-20 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            @endif
                        </div>
                        <input type="file" id="profile_pic" name="profile_pic" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-green-50 file:text-green-700
                            hover:file:bg-green-100">
                    </div>
                </div>

                <!-- First row: First Name and Occupation -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">
                            First Name
                        </label>
                        <input type="text" id="firstName" name="firstName"
                            value="{{ explode(' ', auth()->user()->name)[0] ?? '' }}" placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="occupation" class="block text-sm font-medium text-gray-700 mb-2">
                            Occupation
                        </label>
                        <input type="text" id="occupation" name="occupation" value="{{ $borrowerProfile->occupation }}"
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
                        <input type="text" id="lastName" name="lastName"
                            value="{{ explode(' ', auth()->user()->name)[1] ?? '' }}" placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="salary_range" class="block text-sm font-medium text-gray-700 mb-2">
                            Salary range
                        </label>
                        <input type="text" id="salary_range" name="salary_range"
                            value="{{ $borrowerProfile->salary_range }}" placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Third row: Email and Address -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input type="email" id="email" value="{{ auth()->user()->email }}" readonly
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 bg-gray-100">
                        <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Address
                        </label>
                        <input type="text" id="address" name="address" value="{{ $borrowerProfile->address }}"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Fourth row: Phone Number and ID Card -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" id="phone_number" name="phone_number"
                            value="{{ $borrowerProfile->phone_number }}" placeholder="Enter your phone number"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="id_card" class="block text-sm font-medium text-gray-700 mb-2">
                            ID Card
                        </label>
                        <input type="text" id="id_card" name="id_card" value="{{ $borrowerProfile->id_card }}"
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
                        <input type="text" id="facebook" name="facebook" value="{{ $borrowerProfile->facebook }}"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                    <div>
                        <label for="telegram" class="block text-sm font-medium text-gray-700 mb-2">
                            Telegram
                        </label>
                        <input type="text" id="telegram" name="telegram" value="{{ $borrowerProfile->telegram }}"
                            placeholder="Type here"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center pt-6">
                    <button type="submit"
                        class="bg-green-700 hover:bg-green-800 text-white font-medium py-3 px-8 rounded-md transition duration-200 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard>