@props(['tool'])

@php
    $slug = $tool['slug'] ?? \Illuminate\Support\Str::slug($tool['name']);
    $url = $tool['url'] ?? route('tools.show', $slug);
    $categoryName = $tool['category'] ?? 'Uncategorized';
    $categories = config('tools.categories', []);
    $categoryLabel = $categories[$categoryName] ?? $categoryName;
@endphp

<a href="{{ $url }}" 
   class="tool-card card-hover block bg-white dark:bg-gray-800 rounded-2xl shadow-md p-6 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group"
   data-category="{{ $categoryName }}">
    <div class="flex items-start gap-4 tool-content w-full">
        {{-- Icon --}}
        <div class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br {{ $tool['color'] ?? 'from-purple-500 to-indigo-500' }} flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform duration-300">
            <i class="fas {{ $tool['icon'] ?? 'fa-tools' }} text-white text-xl"></i>
        </div>
        
        {{-- Content --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2 mb-1">
                <h4 class="text-lg font-bold text-gray-800 dark:text-white truncate group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">
                    {{ $tool['name'] }}
                </h4>
                @if(!empty($tool['badge']))
                    <span class="tag-badge bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-xs px-2 py-1 rounded-full whitespace-nowrap">
                        {{ $tool['badge'] }}
                    </span>
                @endif
            </div>
            
            <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">
                {{ $tool['description'] ?? 'A useful tool for your daily tasks' }}
            </p>
            
            <div class="flex items-center justify-between mt-3">
                <span class="text-xs text-gray-500 dark:text-gray-400">
                    <i class="fas fa-tag mr-1"></i> 
                    {{ $categoryLabel }}
                </span>
                <span class="text-purple-600 dark:text-purple-400 text-sm font-medium group-hover:text-purple-700 dark:group-hover:text-purple-300 transition-colors inline-flex items-center">
                    Try Now 
                    <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-300"></i>
                </span>
            </div>
        </div>
    </div>
</a>