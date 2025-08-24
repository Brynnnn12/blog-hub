<x-app-layout>
    <!-- Profile Header Section -->
    <div class="relative overflow-hidden">
        <!-- Hero Background -->
        <div class="bg-gradient-to-br from-blue-50 via-white to-purple-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
                <!-- Profile Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12">
                    <div
                        class="flex flex-col xl:flex-row items-start xl:items-center space-y-8 xl:space-y-0 xl:space-x-12">
                        <!-- Avatar Section -->
                        <div
                            class="flex flex-col sm:flex-row xl:flex-col items-center sm:items-start xl:items-center text-center sm:text-left xl:text-center w-full xl:w-auto">
                            <div class="relative mb-4 sm:mb-0 xl:mb-6 sm:mr-8 xl:mr-0">
                                <x-user-avatar :user="$user" size="w-32 h-32 md:w-40 md:h-40" />
                                <div
                                    class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 border-4 border-white rounded-full">
                                </div>
                            </div>

                            <!-- Follow Stats -->
                            <x-follow-ctr :user="$user">
                                <div class="text-center sm:text-left xl:text-center flex-1 sm:flex-none xl:flex-auto">
                                    <div
                                        class="flex items-center justify-center sm:justify-start xl:justify-center space-x-6 mb-4">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900">{{ $posts->count() }}</div>
                                            <div class="text-sm text-gray-500">Posts</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900" x-text="followersCount"></div>
                                            <div class="text-sm text-gray-500">Followers</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900">{{ rand(10, 50) }}</div>
                                            <div class="text-sm text-gray-500">Following</div>
                                        </div>
                                    </div>

                                    @if (auth()->user() && auth()->user()->id !== $user->id)
                                        <button @click="follow()" x-text="following ? 'Following' : 'Follow'"
                                            :class="following ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' :
                                                'bg-gradient-to-r from-blue-500 to-purple-600 text-white hover:from-blue-600 hover:to-purple-700'"
                                            class="w-full sm:w-auto xl:w-full px-8 py-3 rounded-full font-semibold transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                        </button>
                                    @endif
                                </div>
                            </x-follow-ctr>
                        </div>

                        <!-- Profile Info -->
                        <div class="flex-1">
                            <div class="mb-6">
                                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-2">{{ $user->name }}</h1>
                                <p class="text-xl text-gray-600">{{ $user->username }}</p>
                            </div>

                            @if ($user->bio)
                                <div class="mb-8">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-3">About</h3>
                                    <p class="text-gray-700 leading-relaxed text-lg">{{ $user->bio }}</p>
                                </div>
                            @endif

                            <!-- Profile Badges -->
                            <div class="flex flex-wrap gap-3 mb-8">
                                <span
                                    class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Writer
                                </span>
                                <span
                                    class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                    Creative
                                </span>
                                @if ($posts->count() >= 5)
                                    <span
                                        class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Prolific Writer
                                    </span>
                                @endif
                            </div>

                            <!-- Join Date -->
                            <div class="flex items-center text-gray-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Joined {{ $user->created_at->format('F Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div
                class="absolute -top-4 -right-4 w-72 h-72 bg-gradient-to-br from-blue-400/10 to-purple-400/10 rounded-full blur-3xl">
            </div>
            <div
                class="absolute -bottom-8 -left-8 w-96 h-96 bg-gradient-to-tr from-purple-400/10 to-pink-400/10 rounded-full blur-3xl">
            </div>
        </div>
    </div>

    <!-- Posts Section -->
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    @if ($posts->count() > 0)
                        Latest Stories by {{ $user->name }}
                    @else
                        {{ $user->name }}'s Stories
                    @endif
                </h2>
                <p class="text-gray-600">
                    @if ($posts->count() > 0)
                        Discover {{ $posts->count() }} {{ Str::plural('story', $posts->count()) }} from this author
                    @else
                        This author hasn't published any stories yet
                    @endif
                </p>
            </div>

            <!-- Posts Grid -->
            <div class="space-y-8">
                @forelse ($posts as $p)
                    <x-post-item :post="$p"></x-post-item>
                @empty
                    <div class="text-center py-16">
                        <div
                            class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No Stories Yet</h3>
                        <p class="text-gray-600 mb-6">
                            @if (auth()->user() && auth()->user()->id === $user->id)
                                You haven't published any stories yet. Start writing to share your ideas with the world!
                            @else
                                {{ $user->name }} hasn't published any stories yet. Check back later!
                            @endif
                        </p>
                        @if (auth()->user() && auth()->user()->id === $user->id)
                            <a href="{{ route('post.create') }}"
                                class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-medium rounded-full hover:from-blue-600 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Write Your First Story
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Load More Button (if needed) -->
            @if ($posts->count() >= 10)
                <div class="text-center mt-12">
                    <button
                        class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 bg-white rounded-full hover:bg-gray-50 transition-colors duration-200">
                        Load More Stories
                    </button>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
