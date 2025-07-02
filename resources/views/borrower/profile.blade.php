<!-- <?php
        // ddl(auth()->user())
        ?> -->
<x-auth-user>
    <x-navbar></x-navbar>
    <!-- Hero Section -->
    <div class="bg-green-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    @if($borrowerProfile->profile_pic)
                    <img src="{{ asset('storage/' . $borrowerProfile->profile_pic) }}" alt="{{ auth()->user()->name }}"
                        class="w-20 h-20 rounded-full border-4 border-white"
                        onError="this.src='https://avatar.iran.liara.run/public'">
                    @else
                    <img src="" alt="{{ auth()->user()->firstname }}"
                        class="w-20 h-20 rounded-full border-4 border-white">
                    @endif
                    <div>
                        <h1 class="text-3xl font-bold">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}
                        </h1>
                        <p class="text-green-100 mt-1">{{ $borrowerProfile->occupation }}</p>
                    </div>
                </div>
                <div class="flex flex-col space-y-3">
                    <button
                        class="px-6 py-2 text-white rounded-lg border-2 border-white hover:bg-white bg-opacity-10 hover:text-green-700 transition-all">
                        Home
                    </button>
                    <a href="{{ route('borrower.edit-profile') }}">
                        <button
                            class="px-6 py-2 bg-white text-green-600 rounded-lg hover:bg-gray-50 transition-all font-medium">
                            Edit Profile
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div>
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left Column - Account Details -->
                <div class="flex-1 lg:flex-[2]">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Account Detail</h2>

                        <div class="flex flex-col md:flex-row gap-6">
                            <!-- Personal Info Column -->
                            <div class="flex-1 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">First Name</label>
                                    <p class="text-gray-900">
                                        {{ explode(' ', auth()->user()->firstname)[0] ?? 'User' }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Last Name</label>
                                    <p class="text-gray-900">{{ auth()->user()->lastname }}</p>

                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                                    <p class="text-gray-900">{{ auth()->user()->email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">ID Card</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->id_card }}</p>
                                </div>
                            </div>

                            <!-- Professional Info Column -->
                            <div class="flex-1 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Occupation</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->occupation }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Salary range</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->salary_range }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->address }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Contact</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->phone_number }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media Section -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-medium text-gray-500 mb-3">Social Media</h3>
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Facebook</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->facebook }}</p>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Telegram</label>
                                    <p class="text-gray-900">{{ $borrowerProfile->telegram }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Activity Summary -->
                <div class="flex-1 lg:flex-[1] space-y-6">
                    <!-- Activity Summary Card -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Activity Summary</h2>

                        <div class="flex gap-4">
                            <div class="flex-1 text-center">
                                <div class="text-3xl font-bold text-gray-900 mb-2">{{ $loans->count() }}</div>
                                <div class="text-sm text-gray-500">Loan</div>
                            </div>
                            <div class="flex-1 text-center">
                                <div class="text-3xl font-bold text-gray-900 mb-2">{{ $loans->sum(function($loan) { 
                                    return $loan->payments->where('status', 'pending')->count(); 
                                }) }}</div>
                                <div class="text-sm text-gray-500">Payment Pending</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lender Reviews Section -->
            <div class="mt-12 pt-12 mb-12 border-t border-gray-200">
                <div class="flex items-center justify-between gap-8">
                    <!-- Title -->
                    <div class="flex-shrink-0">
                        <h2 class="text-2xl font-bold text-gray-900">Lender Reviews</h2>
                    </div>

                    <!-- Reviews Grid -->
                    <div class="flex-1 max-w-2xl">
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Review 1 -->
                            <div class="bg-gray-200 rounded-lg p-4 py-8">
                                <div class="flex items-center mb-3">
                                    <img src="https://avatar.iran.liara.run/public" alt="Alice"
                                        onError="this.src='https://avatar.iran.liara.run/public'"
                                        class="w-8 h-8 rounded-full mr-3">
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900">Alice</div>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 leading-relaxed">Always pay back on time!</p>
                            </div>

                            <!-- Review 2 -->
                            <div class="bg-gray-200 rounded-lg p-8">
                                <div class="flex items-center mb-3">
                                    <img src="https://avatar.iran.liara.run/public" alt="Bob"
                                        class="w-8 h-8 rounded-full mr-3">
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900">Bob</div>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 leading-relaxed">Ghosted me and only pay back when I
                                    visited their house...</p>
                            </div>

                            <!-- Review 3 -->
                            <div class="bg-gray-200 rounded-lg p-4 py-8">
                                <div class="flex items-center mb-3">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face"
                                        alt="Charlie" class="w-8 h-8 rounded-full mr-3">
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900">Charlie</div>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 leading-relaxed">Feel free to borrow me again next
                                    time!!</p>
                            </div>

                            <!-- Review 4 -->
                            <div class="bg-gray-200 rounded-lg p-4 py-8">
                                <div class="flex items-center mb-3">
                                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=40&h=40&fit=crop&crop=face"
                                        alt="Diana" class="w-8 h-8 rounded-full mr-3">
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-gray-900">Diana</div>
                                        <div class="flex items-center mt-1">
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            <svg class="w-3 h-3 fill-yellow-400 text-yellow-400" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 leading-relaxed">Always looking forward to your next
                                    loan!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Button -->
                    <div class="flex-shrink-0">
                        <button
                            class="w-10 h-10 bg-white rounded-full shadow-sm border-gray-200 border-2 flex items-center justify-center hover:bg-gray-50 transition-colors"
                            onclick="nextReviews()">
                            <svg class="w-5 h-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-auth-user>