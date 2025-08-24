<article
    class="group bg-white/70 backdrop-blur-sm border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 mb-8 overflow-hidden">
    <div class="flex">
        <div class="p-8 flex-1">
            <a href="{{ route('post.show', [
                'username' => $post->user->username,
                'post' => $post->slug,
            ]) }}"
                class="block">
                <h2
                    class="mb-4 text-2xl font-bold tracking-tight text-gray-900 group-hover:text-blue-600 transition-colors duration-200 line-clamp-2">
                    {{ $post->title }}
                </h2>
            </a>
            <p class="mb-6 text-gray-600 leading-relaxed line-clamp-3">
                {{ Str::words(strip_tags($post->content), 25) }}
            </p>

            <!-- Author and Meta Info -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">
                            {{ strtoupper(substr($post->user->username, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <a href="{{ route('profile.show', $post->user->username) }}"
                            class="font-medium text-gray-900 hover:text-blue-600 transition-colors duration-200">
                            {{ $post->user->username }}
                        </a>
                        <p class="text-sm text-gray-500">
                            {{ $post->created_at->format('M d, Y') }} · {{ $post->readTime() }} min read
                        </p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <span
                        class="inline-flex items-center space-x-1 text-gray-500 hover:text-red-500 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ $post->claps_count }}</span>
                    </span>
                </div>
            </div>
        </div>

        <!-- Image Section -->
        <a href="{{ route('post.show', [
            'username' => $post->user->username,
            'post' => $post->slug,
        ]) }}"
            class="block w-48 flex-shrink-0">
            @if ($post->imageUrl())
                <img class="w-full h-full max-h-64 object-cover group-hover:scale-105 transition-transform duration-300"
                    src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" />
            @else
                <div
                    class="w-full h-full max-h-64 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center group-hover:from-gray-200 group-hover:to-gray-300 transition-all duration-300">
                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </a>
    </div>
</article>
