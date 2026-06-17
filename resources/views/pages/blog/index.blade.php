@php
    use App\Models\BlogPost;
@endphp

<x-layout.public>
    <x-slot name="title">Blog - ToolNester</x-slot>
    <x-slot name="description">Latest articles, tutorials, and updates about tools and development.</x-slot>

    {{-- Blog Header --}}
    <section class="bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h1 class="text-4xl sm:text-5xl font-black mb-4">Blog</h1>
            <p class="text-xl text-white/80 max-w-2xl">Latest articles, tutorials, and updates about tools, development, and design.</p>
        </div>
    </section>

    {{-- Featured Posts --}}
    @if($featuredPosts->count() > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featuredPosts as $post)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                        @if($post->featured_image)
                            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-br from-purple-200 to-indigo-200 dark:from-purple-900/30 dark:to-indigo-900/30 flex items-center justify-center">
                                <i class="fas fa-newspaper text-5xl text-purple-400"></i>
                            </div>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-3">
                                @if($post->category)
                                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                                        {{ $post->category->name }}
                                    </span>
                                @endif
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $post->published_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2 mb-4">{{ $post->excerpt ?? Str::limit($post->content, 150) }}</p>
                            <a href="{{ route('blog.show', $post) }}" class="text-purple-600 dark:text-purple-400 font-medium hover:text-purple-700 dark:hover:text-purple-300 inline-flex items-center">
                                Read More <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Blog Content --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            {{-- Sidebar --}}
            <aside class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 sticky top-4">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-tags mr-2 text-purple-600"></i> Categories
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('blog.index') }}" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                                <span>All Posts</span>
                                <span class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">{{ BlogPost::published()->count() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('blog.category', $cat) }}" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-xs bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">{{ $cat->posts_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            {{-- Posts Grid --}}
            <div class="lg:col-span-3">
                @if($posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($posts as $post)
                            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                                @if($post->featured_image)
                                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center">
                                        <i class="fas fa-file-alt text-4xl text-gray-400"></i>
                                    </div>
                                @endif
                                <div class="p-6">
                                    <div class="flex items-center gap-2 mb-3">
                                        @if($post->category)
                                            <span class="text-xs font-medium px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">
                                                {{ $post->category->name }}
                                            </span>
                                        @endif
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $post->published_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                                        <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2 mb-3">{{ $post->excerpt ?? Str::limit($post->content, 120) }}</p>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                By {{ $post->author->name }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-400">
                                            <span><i class="far fa-eye mr-1"></i> {{ $post->views }}</span>
                                            <span><i class="far fa-clock mr-1"></i> {{ $post->published_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl">
                        <i class="fas fa-newspaper text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">No posts yet</h3>
                        <p class="text-gray-500 dark:text-gray-400">Check back soon for new articles!</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout.public>