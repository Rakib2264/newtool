<x-layout.public>
    <x-slot name="title">{{ $post->meta_title ?? $post->title }} - ToolNester</x-slot>
    <x-slot name="description">{{ $post->meta_description ?? $post->excerpt }}</x-slot>

    {{-- Blog Header --}}
    <section class="bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="flex items-center gap-3 mb-4">
                @if($post->category)
                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-white/20 text-white">
                        {{ $post->category->name }}
                    </span>
                @endif
                <span class="text-sm text-white/80">{{ $post->published_at->format('M d, Y') }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black mb-4">{{ $post->title }}</h1>
            <div class="flex items-center gap-4 text-white/80">
                <span>By {{ $post->author->name }}</span>
                <span>•</span>
                <span><i class="far fa-eye mr-1"></i> {{ $post->views }} views</span>
                <span>•</span>
                <span>{{ $post->published_at->diffForHumans() }}</span>
            </div>
        </div>
    </section>

    {{-- Blog Content --}}
    <section class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 md:p-8">
            @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full rounded-xl mb-8">
            @endif

            <div class="prose prose-lg dark:prose-invert max-w-none">
                {!! $post->content !!}
            </div>

            {{-- Share Buttons --}}
            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Share this article:</p>
                <div class="flex gap-3">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(route('blog.show', $post)) }}" target="_blank" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 hover:bg-blue-500 hover:text-white rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post)) }}" target="_blank" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 hover:bg-blue-600 hover:text-white rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blog.show', $post)) }}" target="_blank" class="w-10 h-10 bg-gray-100 dark:bg-gray-700 hover:bg-blue-700 hover:text-white rounded-lg flex items-center justify-center transition-colors">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Related Posts --}}
        @if($relatedPosts->count() > 0)
            <div class="mt-12">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Related Articles</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $related)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300">
                            @if($related->featured_image)
                                <img src="{{ asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-32 object-cover">
                            @else
                                <div class="w-full h-32 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center">
                                    <i class="fas fa-file-alt text-2xl text-gray-400"></i>
                                </div>
                            @endif
                            <div class="p-4">
                                <h4 class="font-bold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                                    <a href="{{ route('blog.show', $related) }}">{{ $related->title }}</a>
                                </h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $related->published_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layout.public>