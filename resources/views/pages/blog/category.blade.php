@php
    use App\Models\BlogPost;
@endphp

<x-layout.public>
    <x-slot name="title">{{ $category->name }} - Blog - ToolNester</x-slot>
    <x-slot name="description">Articles about {{ $category->name }}</x-slot>

    {{-- Category Header --}}
    <section class="bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h1 class="text-4xl sm:text-5xl font-black mb-4">Category: {{ $category->name }}</h1>
            <p class="text-xl text-white/80 max-w-2xl">{{ $posts->total() }} articles found</p>
        </div>
    </section>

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
                                <a href="{{ route('blog.category', $cat) }}" class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 {{ $cat->id === $category->id ? 'bg-purple-50 dark:bg-purple-900/20 text-purple-600 dark:text-purple-400' : '' }}">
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
                                        <span class="text-xs text-gray-500 dark:text-gray-400">By {{ $post->author->name }}</span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">
                                            <i class="far fa-eye mr-1"></i> {{ $post->views }}
                                        </span>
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
                        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">No posts in this category</h3>
                        <a href="{{ route('blog.index') }}" class="text-purple-600 dark:text-purple-400 hover:underline">View all posts</a>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout.public>