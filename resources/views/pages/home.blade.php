<x-layout.public>
    <x-slot name="title">ToolNester — One Stop Free Tools for Developers & Designers</x-slot>
    <x-slot name="description">{{ count(config('tools.tools', [])) }}+ free online tools — formatters, converters, generators, calculators and more. No signup, instant results.</x-slot>
    {{-- Tool Grid Section --}}
    <main id="tools" class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 dark:text-white">Explore Tools</h2>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Find the perfect tool for your needs</p>
            </div>
        </div>
        <livewire:tool-grid />
    </main>

    {{-- CTA Section --}}
    <section class="py-16 bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-black mb-4">Ready to Boost Your Productivity?</h2>
            <p class="text-xl text-white/80 mb-8">Join thousands of users who use ToolNester every day</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="#tools" class="px-8 py-4 bg-white text-purple-700 rounded-2xl font-bold hover:shadow-2xl transition-all duration-300 hover:scale-105 transform">
                    <i class="fas fa-rocket mr-2"></i>Start Using Tools
                </a>
                <a href="#" class="px-8 py-4 bg-white/10 backdrop-blur-sm border border-white/30 text-white rounded-2xl font-bold hover:bg-white/20 transition-all duration-300">
                    <i class="fas fa-book-open mr-2"></i>Read Blog
                </a>
            </div>
        </div>
    </section>
</x-layout.public>
