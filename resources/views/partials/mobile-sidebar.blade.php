@php
    $allTools = collect(config('tools.tools', []));
    $baseCategories = config('tools.categories', [
        'developer' => 'Developer',
        'designer' => 'Designer',
        'converter' => 'Converter',
        'formatter' => 'Formatter',
        'generator' => 'Generator',
        'calculator' => 'Calculator',
    ]);

    $icons = [
        'developer' => ['icon' => 'fa-code', 'color' => 'text-blue-600'],
        'designer' => ['icon' => 'fa-palette', 'color' => 'text-pink-600'],
        'converter' => ['icon' => 'fa-exchange-alt', 'color' => 'text-teal-600'],
        'formatter' => ['icon' => 'fa-edit', 'color' => 'text-amber-600'],
        'generator' => ['icon' => 'fa-cog', 'color' => 'text-purple-600'],
        'calculator' => ['icon' => 'fa-calculator', 'color' => 'text-red-600'],
    ];

    $formattedCategories = [];
    foreach ($baseCategories as $slug => $name) {
        $count = $allTools->where('category', $slug)->count();
        $formattedCategories[$slug] = [
            'name' => $name,
            'icon' => $icons[$slug]['icon'] ?? 'fa-folder',
            'color' => $icons[$slug]['color'] ?? 'text-gray-600',
            'count' => $count,
        ];
    }
    
    // Default category if not set
    $currentCategory = $category ?? 'all';
@endphp

<div id="mobileSidebar" class="mobile-sidebar">
  <div class="p-6">
    <div class="flex items-center justify-between mb-6">
      <h3 class="text-lg font-black text-gray-800 dark:text-white">Categories</h3>
      <button data-action="close-sidebar" class="touch-target p-2 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg" aria-label="Close categories">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>

    <div class="space-y-2">
      {{-- All Tools --}}
      <button type="button" wire:click="setCategory('all')"
              class="w-full text-left category-item @if($currentCategory === 'all') active @endif px-4 py-3 rounded-lg cursor-pointer flex items-center justify-between transition-all duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
        <div class="flex items-center">
          <i class="fas fa-th-large mr-3 text-purple-600"></i>
          <span class="font-semibold text-gray-700 dark:text-gray-300">All Tools</span>
        </div>
        <span class="text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 px-2 py-1 rounded-full font-bold">{{ count(config('tools.tools', [])) }}</span>
      </button>

      {{-- Categories --}}
      @foreach($formattedCategories as $slug => $cat)
        @if(is_array($cat))
          <button type="button" wire:click="setCategory('{{ $slug }}')"
                  class="w-full text-left category-item @if($currentCategory === $slug) active @endif px-4 py-3 rounded-lg cursor-pointer flex items-center justify-between transition-all duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
            <div class="flex items-center">
              <i class="fas {{ $cat['icon'] ?? 'fa-folder' }} mr-3 {{ $cat['color'] ?? 'text-gray-600' }}"></i>
              <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $cat['name'] ?? $slug }}</span>
            </div>
            <span class="text-xs {{ $currentCategory === $slug ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }} px-2 py-1 rounded-full font-bold">
              {{ $cat['count'] ?? 0 }}
            </span>
          </button>
        @endif
      @endforeach
    </div>

    <div class="mt-8 p-4 bg-gradient-to-br from-purple-100 to-indigo-100 dark:from-purple-900/30 dark:to-indigo-900/30 rounded-xl border border-purple-200 dark:border-purple-800">
      <div class="flex items-center mb-3">
        <i class="fas fa-star text-yellow-500 mr-2"></i>
        <span class="font-bold text-sm text-gray-800 dark:text-white">Featured</span>
      </div>
      <p class="text-xs text-gray-600 dark:text-gray-300 mb-3">New tools added every week!</p>
      <a href="#" class="block text-center w-full py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all duration-300">
        View Latest
      </a>
    </div>
  </div>
</div>