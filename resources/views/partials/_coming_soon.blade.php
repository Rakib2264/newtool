{{--
    Fallback shown via @includeFirst when resources/views/tools/partials/{slug}.blade.php
    doesn't exist yet. Keeps things honest instead of pretending the tool works.
--}}
<div class="tool-container w-full p-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mb-6">
    <div class="bg-white/10 backdrop-blur-lg rounded-xl p-8 text-white text-center">
        <i class="fas {{ $tool['icon'] ?? 'fa-tools' }} text-5xl mb-4"></i>
        <h3 class="text-xl font-bold mb-2">This tool is on its way</h3>
        <p class="text-white/80">{{ $tool['name'] }} hasn't been built yet — check back soon.</p>
        <a href="{{ route('tools.category', $tool['category_slug'] ?? 'all') }}" class="inline-block mt-4 px-6 py-2.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-semibold transition-colors">
            <i class="fas fa-arrow-left mr-1.5"></i> Browse other tools
        </a>
    </div>
</div>