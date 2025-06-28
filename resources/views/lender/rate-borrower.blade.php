<x-dashboard>
    <x-navbar></x-navbar>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Rate Your Borrower Section -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Rate Your Borrower</h1>
                <p class="text-gray-600">Share your experience and help others make informed decisions.</p>
            </div>

            <!-- Top Cancel/Submit Buttons -->
            <div class="flex justify-center gap-4 mb-16">
                <a href="#" class="px-8 py-2 border border-gray-300 rounded-md text-gray-700 bg-white">
                    Cancel
                </a>
                <button id="top-submit-review" class="px-8 py-2 bg-green-800 text-white rounded-md">
                    Submit Review
                </button>
            </div>

            <!-- Rating and Review Form -->
            <div class="flex flex-col md:flex-row items-center gap-12 mb-16">
                <!-- Left Column - Write a Review -->
                <div class="w-full md:w-1/3">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Write a Review</h2>
                    <p class="text-gray-600">Please provide your feedback below.</p>
                </div>

                <!-- Right Column - Rating and Comment -->
                <div class="w-full md:w-2/3">
                    <form id="review-form" class="space-y-8">
                        <!-- Rating Stars -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <div class="flex gap-4">
                                <button type="button" class="rating-star p-2 bg-white rounded-md" data-rating="1">
                                    <span class="text-yellow-400">⭐</span>
                                </button>
                                <button type="button" class="rating-star p-2 bg-white rounded-md" data-rating="2">
                                    <span class="text-yellow-400">⭐⭐</span>
                                </button>
                                <button type="button" class="rating-star p-2 bg-white rounded-md" data-rating="3">
                                    <span class="text-yellow-400">⭐⭐⭐</span>
                                </button>
                                <button type="button" class="rating-star p-2 bg-white rounded-md" data-rating="4">
                                    <span class="text-yellow-400">⭐⭐⭐⭐</span>
                                </button>
                                <button type="button" class="rating-star p-2 bg-white rounded-md" data-rating="5">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Tap on your rating</p>
                        </div>

                        <!-- Comment Section -->
                        <div>
                            <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                            <textarea id="comment" name="comment" rows="6"
                                class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                                placeholder="Write your review here..."></textarea>
                            <p class="text-xs text-gray-500 mt-1">Be as detailed as possible.</p>
                        </div>

                        <!-- Bottom Cancel/Submit Buttons -->
                        <div class="flex gap-4 justify-end">
                            <a href="#" class="px-8 py-2 border border-gray-300 rounded-md text-gray-700 bg-white">
                                Cancel
                            </a>
                            <button type="submit" class="px-8 py-2 bg-green-800 text-white rounded-md">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Recent Reviews Section -->
            <div class="flex flex-col md:flex-row items-center gap-12">
                <!-- Left Column - Recent Reviews Title -->
                <div class="w-full md:w-1/3">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Recent Reviews</h2>
                    <p class="text-gray-600">What others are saying about this borrower.</p>
                </div>

                <!-- Right Column - Review Cards -->
                <div class="w-full flex flex-row justify-between md:w-2/3">
                    <!-- Review Card 1 -->
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-center mb-2">
                            <img src="https://placehold.co/600?text=Alice" alt="Alice"
                                class="w-8 h-8 rounded-full mr-2">
                            <span class="font-medium">Alice</span>
                        </div>
                        <div class="flex text-yellow-400 mb-2">
                            <span>⭐⭐⭐⭐⭐</span>
                        </div>
                        <p class="text-gray-800">Great experience, very reliable.</p>
                    </div>

                    <!-- Review Card 2 -->
                    <div class="bg-white p-6 rounded-lg">
                        <div class="flex items-center mb-2">
                            <img src="https://placehold.co/600?text=Bob" alt="Bob" class="w-8 h-8 rounded-full mr-2">
                            <span class="font-medium">Bob</span>
                        </div>
                        <div class="flex text-yellow-400 mb-2">
                            <span>⭐⭐⭐⭐⭐</span>
                        </div>
                        <p class="text-gray-800">Smooth transaction, highly recommend!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-footer></x-footer>

    <script>

    </script>
</x-dashboard>