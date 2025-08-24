<x-app-layout>
    <article class="min-h-screen">
        <!-- Hero Section with Featured Image -->
        @if ($post->imageUrl())
            <div class="relative h-96 md:h-[28rem] overflow-hidden">
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            </div>
        @endif

        <!-- Main Content Container -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Article Header -->
            <div class="py-8 md:py-12 {{ $post->imageUrl() ? '-mt-32 relative z-10' : '' }}">
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-xl p-8 md:p-12">
                    <!-- Category Badge -->
                    <div class="mb-6">
                        <span
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white text-sm font-medium rounded-full">
                            {{ $post->category->name }}
                        </span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-8">
                        {{ $post->title }}
                    </h1>

                    <!-- Author Section -->
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-gray-200 pb-8 mb-8 space-y-4 sm:space-y-0">
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <x-user-avatar :user="$post->user" size="w-14 h-14" />
                                <div
                                    class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 border-2 border-white rounded-full">
                                </div>
                            </div>

                            <div class="flex-1">
                                <x-follow-ctr :user="$post->user"
                                    class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-3">
                                    <div>
                                        <a href="{{ route('profile.show', $post->user) }}"
                                            class="text-lg font-semibold text-gray-900 hover:text-blue-600 transition-colors duration-200">
                                            {{ $post->user->name }}
                                        </a>
                                        <p class="text-sm text-gray-500">{{ $post->user->username }}</p>
                                    </div>

                                    @auth
                                        @if ($post->user_id !== Auth::id())
                                            <button x-text="following ? 'Following' : 'Follow'"
                                                :class="following ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' :
                                                    'bg-blue-600 text-white hover:bg-blue-700'"
                                                @click="follow()"
                                                class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-200 w-fit">
                                            </button>
                                        @endif
                                    @endauth
                                </x-follow-ctr>
                            </div>
                        </div>

                        <!-- Article Meta -->
                        <div class="text-left sm:text-right">
                            <div class="flex flex-col sm:items-end space-y-1 text-sm text-gray-500">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $post->readTime() }} min read
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $post->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons for Author -->
                    @if ($post->user_id === Auth::id())
                        <div class="flex items-center space-x-4 mb-8 p-4 bg-blue-50 rounded-xl border border-blue-200">
                            <div class="flex-1">
                                <p class="text-sm text-blue-700 font-medium">This is your post</p>
                                <p class="text-xs text-blue-600">You can edit or delete this post</p>
                            </div>
                            <div class="flex space-x-3">
                                <a href="{{ route('post.edit', $post->slug) }}"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>
                                <form class="inline-block" action="{{ route('post.destroy', $post) }}" method="post"
                                    onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <!-- Content -->
                    <div class="prose prose-lg max-w-none">
                        <div class="text-gray-700 leading-relaxed text-lg">
                            {!! nl2br(e($post->content)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Engagement Section -->
            <div class="py-8">
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-6">
                            <!-- Clap Button -->
                            <x-clap-button :post="$post" />

                            <!-- Share Button -->
                            <button
                                class="flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                </svg>
                                <span class="text-sm font-medium">Share</span>
                            </button>
                        </div>

                        <!-- Reading Progress -->
                        <div class="text-sm text-gray-500">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                {{ rand(100, 500) }} views
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Author Bio Section -->
            <div class="py-8 border-t border-gray-200">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-6 md:p-8">
                    <div class="flex flex-col sm:flex-row items-start space-y-4 sm:space-y-0 sm:space-x-6">
                        <x-user-avatar :user="$post->user" size="w-16 h-16" />
                        <div class="flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                Written by {{ $post->user->name }}
                            </h3>
                            @if ($post->user->bio)
                                <p class="text-gray-600 mb-4">{{ $post->user->bio }}</p>
                            @else
                                <p class="text-gray-500 mb-4 italic">This author hasn't written a bio yet.</p>
                            @endif
                            <div
                                class="flex flex-col sm:flex-row items-start sm:items-center space-y-3 sm:space-y-0 sm:space-x-4">
                                <a href="{{ route('profile.show', $post->user) }}"
                                    class="inline-flex items-center justify-center px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200 w-full sm:w-auto">
                                    View Profile
                                </a>
                                @auth
                                    @if ($post->user_id !== Auth::id())
                                        <x-follow-ctr :user="$post->user">
                                            <button x-text="following ? 'Following' : 'Follow'"
                                                :class="following ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' :
                                                    'bg-blue-600 text-white hover:bg-blue-700'"
                                                @click="follow()"
                                                class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 w-full sm:w-auto">
                                            </button>
                                        </x-follow-ctr>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>
</x-app-layout>
