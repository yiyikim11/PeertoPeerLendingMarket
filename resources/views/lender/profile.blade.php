<x-auth-user>
    <x-nav-bar></x-nav-bar>
    <!-- Hero Section -->
    <div class="bg-green-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="https://plus.unsplash.com/premium_photo-1677545183884-421157b2da02?q=80&w=1172&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        alt="John Doe" class="w-20 h-20 rounded-full border-4 border-white">
                    <div>
                        <h1 class="text-3xl font-bold">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</h1>
                        <p class="text-green-100 mt-1">{{ $lenderProfile->occupation }}</p>
                    </div>
                </div>
                <div class="flex flex-col space-y-3">
                    <button
                        class="px-6 py-2 hover:bg-white bg-opacity-10 hover:text-green-700 text-white rounded-lg border-2 border-white hover:bg-opacity-30 transition-all">
                        Home
                    </button>
                    <a href="{{ route('lender.edit-profile') }}">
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
                                    <p class="text-gray-900">{{ auth()->user()->firstname }}</p>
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
                                    <p class="text-gray-900">
                                        <span class="text-green-600">{{ $lenderProfile->id_card }}</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Professional Info Column -->
                            <div class="flex-1 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Occupation</label>
                                    <p class="text-gray-900">{{$lenderProfile->occupation}}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Salary range</label>
                                    <p class="text-gray-900">{{ $lenderProfile->salary_range }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Address</label>
                                    <p class="text-gray-900">{{ $lenderProfile->address }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Contact</label>
                                    <p class="text-gray-900">{{ $lenderProfile->phone_number }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Column - Activity Summary -->
                <div class="flex-1 lg:flex-[1] space-y-6">
                    <!-- Activity Summary Card -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Lending Summary</h2>

                        <div class="flex gap-4">
                            <div class="flex-1 text-center">
                                <div class="text-3xl font-bold text-gray-900 mb-2">0</div>
                                <div class="text-sm text-gray-500">Loan Packages</div>
                            </div>
                            <div class="flex-1 text-center">
                                <div class="text-3xl font-bold text-gray-900 mb-2">0</div>
                                <div class="text-sm text-gray-500">Reviews</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Borrower Reviews Section -->
            <div class="mt-12 pt-12 mb-12 border-t border-gray-200">
                <div class="flex items-center justify-between gap-8">
                    <!-- Title -->
                    <div class="flex-shrink-0">
                    </div>




                </div>
            </div>
        </div>
    </div>
</x-auth-user>