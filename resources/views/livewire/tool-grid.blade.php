<div>
  <div class="lg:grid lg:grid-cols-12 lg:gap-8">

    {{-- Mobile Categories Toggle --}}
    <button type="button" data-action="open-sidebar" class="lg:hidden mobile-categories-toggle">
      <div class="flex items-center">
        <i class="fas fa-filter text-purple-600 dark:text-purple-400 mr-3 text-xl"></i>
        <h3 class="text-lg font-black text-gray-800 dark:text-white">Categories</h3>
      </div>
      <i class="fas fa-chevron-right text-purple-600 dark:text-purple-400 text-xl"></i>
    </button>

    {{-- Desktop Sidebar --}}
    <aside class="hidden lg:block lg:col-span-3 sidebar">
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
        <div class="flex items-center mb-6">
          <i class="fas fa-filter text-purple-600 dark:text-purple-400 mr-3 text-xl"></i>
          <h3 class="text-lg font-black text-gray-800 dark:text-white">Categories</h3>
        </div>

        <div class="space-y-2">
          <button type="button" wire:click="setCategory('all')"
                  class="w-full text-left category-item @if($category==='all') active @endif px-4 py-3 rounded-lg cursor-pointer flex items-center justify-between">
            <div class="flex items-center">
              <i class="fas fa-th-large mr-3 text-purple-600"></i>
              <span class="font-semibold text-gray-700 dark:text-gray-300">All Tools</span>
            </div>
            <span class="text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 px-2 py-1 rounded-full font-bold">{{ count(config('tools.tools', [])) }}</span>
          </button>

          @foreach($categories as $slug => $cat)
            <button type="button" wire:click="setCategory('{{ $slug }}')"
                    class="w-full text-left category-item @if($category===$slug) active @endif px-4 py-3 rounded-lg cursor-pointer flex items-center justify-between">
              <div class="flex items-center">
                <i class="fas {{ $cat['icon'] ?? 'fa-folder' }} mr-3 {{ $cat['color'] ?? 'text-gray-600' }}"></i>
                <span class="font-semibold text-gray-700 dark:text-gray-300">{{ $cat['name'] }}</span>
              </div>
              <span class="text-xs {{ $category===$slug ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }} px-2 py-1 rounded-full font-bold">{{ $cat['count'] ?? 0 }}</span>
            </button>
          @endforeach
        </div>

        <div class="mt-8 p-4 bg-gradient-to-br from-purple-100 to-indigo-100 dark:from-purple-900/30 dark:to-indigo-900/30 rounded-xl border border-purple-200 dark:border-purple-800">
          <div class="flex items-center mb-3">
            <i class="fas fa-star text-yellow-500 mr-2"></i>
            <span class="font-bold text-sm text-gray-800 dark:text-white">Featured</span>
          </div>
          <p class="text-xs text-gray-600 dark:text-gray-300 mb-3">New tools added every week!</p>
          <button type="button" class="w-full py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all duration-300">View Latest</button>
        </div>
      </div>
    </aside>

    {{-- Main column --}}
    <div class="lg:col-span-9">

      {{-- Search + count + view toggle --}}
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="relative flex-1">
          <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
          <input type="search" wire:model.live.debounce.300ms="search"
                 placeholder="Search {{ count(config('tools.tools', [])) }}+ tools..."
                 class="w-full pl-12 pr-4 py-3 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 transition" />
          <div wire:loading wire:target="search" class="absolute right-4 top-1/2 -translate-y-1/2">
            <div class="loading-spinner" style="border-top-color:#7c3aed"></div>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <span class="text-sm text-gray-600 dark:text-gray-400">
            <span class="font-bold text-purple-600 dark:text-purple-400">{{ $total }}</span> tools
          </span>
          <div class="view-toggle">
            <button type="button" wire:click="setView('grid')" class="@if($view==='grid') active @endif" aria-label="Grid view"><i class="fas fa-th"></i></button>
            <button type="button" wire:click="setView('list')" class="@if($view==='list') active @endif" aria-label="List view"><i class="fas fa-list"></i></button>
          </div>
        </div>
      </div>

      {{-- Grid --}}
      <div id="toolsGrid" class="{{ $view === 'grid' ? 'tools-grid-view' : 'tools-list-view space-y-4' }}">
        @forelse($tools as $tool)
          <x-tool-card :tool="$tool" />
        @empty
          <div class="col-span-full text-center py-16 bg-white dark:bg-gray-800 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700">
            <i class="fas fa-search text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2">No tools found</h3>
            <p class="text-gray-500 dark:text-gray-400">Try a different search or category.</p>
          </div>
        @endforelse
      </div>

      {{-- Load More --}}
      @if($hasMore)
        <div class="text-center mt-8">
          <button type="button" wire:click="loadMore" wire:loading.attr="disabled"
                  class="px-10 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-2xl font-bold hover:shadow-2xl transition-all duration-300 hover:scale-105 transform text-base disabled:opacity-60">
            <span wire:loading.remove wire:target="loadMore"><i class="fas fa-plus-circle mr-2"></i>Load More Tools</span>
            <span wire:loading wire:target="loadMore"><span class="loading-spinner mr-2"></span>Loading...</span>
          </button>
        </div>
      @endif
    </div>
  </div>
</div>
