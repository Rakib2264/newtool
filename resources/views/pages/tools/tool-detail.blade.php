<x-layout.public>
    <x-slot name="title">{{ $tool['meta_title'] ?? $tool['name'] . ' - Free Online Tool | ToolNester' }}</x-slot>
    <x-slot
        name="description">{{ $tool['meta_description'] ?? ($tool['short_description'] ?? ($tool['description'] ?? 'Free online tool')) }}</x-slot>

    @include('partials._tool-seo', ['tool' => $tool])

    {{-- Tool Details Hero Section --}}
    <section class="tool-details-hero bg-gradient-to-br from-purple-600 via-purple-700 to-indigo-800 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div class="text-white z-10">
                    <div class="flex items-center mb-4">
                        <div
                            class="tool-icon bg-white/20 backdrop-blur-lg shadow-lg mr-4 w-16 h-16 rounded-2xl flex items-center justify-center">
                            <i class="fas {{ $tool['icon'] ?? 'fa-tools' }} text-white text-3xl"></i>
                        </div>
                        <span class="tag-badge bg-white/20 backdrop-blur-lg text-white px-4 py-2 rounded-full">
                            {{ $tool['category'] ?? 'Tool' }}
                        </span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black mb-4">{{ $tool['name'] }}</h1>
                    <p class="text-xl mb-6 opacity-90">
                        {{ $tool['description'] ?? 'Powerful tool for your daily tasks' }}</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="tag-badge bg-white/20 backdrop-blur-lg text-white">
                            <i class="fas fa-star text-yellow-300 mr-1"></i> {{ $tool['rating'] ?? '4.8' }} Rating
                        </span>
                        <span class="tag-badge bg-white/20 backdrop-blur-lg text-white">
                            <i class="fas fa-user mr-1"></i> {{ number_format($tool['usage_count'] ?? 12500) }} Users
                        </span>
                        <span class="tag-badge bg-white/20 backdrop-blur-lg text-white">
                            <i class="fas fa-clock mr-1"></i> Instant Results
                        </span>
                    </div>
                    <div class="flex space-x-4">
                        <a href="#tool-section" data-tab-link="tool"
                            class="px-8 py-3 bg-white text-purple-600 rounded-xl font-bold hover:shadow-lg transition-all duration-300 hover:scale-105 transform">
                            Use Tool Now
                        </a>
                    </div>
                </div>

                <div class="relative z-10 flex justify-center">
                    <div
                        class="tool-container w-full max-w-md p-6 shadow-2xl bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl">
                        <h3 class="text-white text-xl font-bold mb-4 text-center">{{ $tool['name'] }}</h3>
                        <div class="bg-white/20 backdrop-blur-lg rounded-xl p-6 text-white text-center">
                            <i class="fas {{ $tool['icon'] ?? 'fa-tools' }} text-6xl mb-4"></i>
                            <p class="text-lg">Ready to use</p>
                            <p class="text-sm opacity-80">Click below to get started</p>
                            <a href="#tool-section" data-tab-link="tool"
                                class="inline-block mt-4 px-6 py-3 bg-white text-purple-600 rounded-lg font-bold hover:shadow-lg transition-all duration-300">
                                Launch Tool
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="blob bg-purple-300 w-72 h-72 -top-24 -left-24 absolute rounded-full filter blur-60 opacity-30">
        </div>
        <div class="blob bg-pink-300 w-96 h-96 -bottom-24 -right-24 absolute rounded-full filter blur-60 opacity-30">
        </div>
    </section>

    {{-- Tool Navigation Tabs --}}
    <section class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex overflow-x-auto space-x-8 py-4">
                <button
                    class="tool-tab active px-4 py-2 text-sm font-medium whitespace-nowrap text-purple-600 border-b-3 border-purple-600"
                    data-tab="tool">
                    <i class="fas fa-calculator mr-2"></i>Use Tool
                </button>
                <button
                    class="tool-tab px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 dark:text-gray-400 hover:text-purple-600"
                    data-tab="about">
                    <i class="fas fa-info-circle mr-2"></i>About
                </button>
                <button
                    class="tool-tab px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 dark:text-gray-400 hover:text-purple-600"
                    data-tab="how-to-use">
                    <i class="fas fa-play-circle mr-2"></i>How to Use
                </button>
                <button
                    class="tool-tab px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 dark:text-gray-400 hover:text-purple-600"
                    data-tab="features">
                    <i class="fas fa-star mr-2"></i>Features
                </button>
                <button
                    class="tool-tab px-4 py-2 text-sm font-medium whitespace-nowrap text-gray-600 dark:text-gray-400 hover:text-purple-600"
                    data-tab="faq">
                    <i class="fas fa-question-circle mr-2"></i>FAQ
                </button>
            </div>
        </div>
    </section>

    {{-- Tool Content Sections --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-12">

        {{-- Tool Section --}}
        <section id="tool-section" class="tool-section active">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- Main Tool Area --}}
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">{{ $tool['name'] }}</h2>

                        @if (view()->exists('partials.' . ($tool['slug'] ?? '')))
                            @include('partials.' . $tool['slug'], ['tool' => $tool])
                        @else
                            @dump($tool)
                            @include('partials._coming_soon', ['tool' => $tool])
                        @endif
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl p-4 mt-6">
                            <h4 class="font-bold text-gray-800 dark:text-white mb-2"><i
                                    class="fas fa-lightbulb text-yellow-500 mr-1"></i> Quick Tip</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $tool['tip'] ?? 'Results update instantly in your browser — nothing is sent to a server.' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Tool Information</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Category</span>
                                <span
                                    class="font-semibold text-gray-800 dark:text-white">{{ $tool['category'] ?? 'General' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Rating</span>
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-400 mr-1"></i>
                                    <span
                                        class="font-semibold text-gray-800 dark:text-white">{{ $tool['rating'] ?? '4.8' }}/5</span>
                                </div>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Users</span>
                                <span
                                    class="font-semibold text-gray-800 dark:text-white">{{ number_format($tool['usage_count'] ?? 12543) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Last Updated</span>
                                <span
                                    class="font-semibold text-gray-800 dark:text-white">{{ now()->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Share This Tool</h3>
                        <div class="flex space-x-3">
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($tool['name']) }}"
                                target="_blank" rel="noopener"
                                class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank" rel="noopener"
                                class="w-10 h-10 bg-blue-800 text-white rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}"
                                target="_blank" rel="noopener"
                                class="w-10 h-10 bg-blue-700 text-white rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <button type="button" data-copy-link
                                class="w-10 h-10 bg-gray-800 text-white rounded-lg flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="fas fa-link"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Related Tools</h3>
                        <div class="space-y-4">
                            @php
                                $allTools = config('tools.tools', []);
                                $currentSlug = $tool['slug'] ?? null;
                                $currentCategory = $tool['category'] ?? null;

                                // Prefer same-category tools; fall back to any other tool if the
                                // category has fewer than 3 siblings.
                                $sameCategory = array_filter($allTools, function ($t) use (
                                    $currentSlug,
                                    $currentCategory,
                                ) {
                                    return ($t['slug'] ?? null) !== $currentSlug &&
                                        ($t['category'] ?? null) === $currentCategory;
                                });

                                $others = array_filter($allTools, function ($t) use ($currentSlug, $currentCategory) {
                                    return ($t['slug'] ?? null) !== $currentSlug &&
                                        ($t['category'] ?? null) !== $currentCategory;
                                });

                                $relatedTools = array_slice(
                                    array_merge(array_values($sameCategory), array_values($others)),
                                    0,
                                    3,
                                );
                            @endphp

                            @forelse($relatedTools as $related)
                                <a href="{{ route('tools.show', $related['slug']) }}"
                                    class="flex items-center p-3 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors duration-200">
                                    <div
                                        class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 shadow-lg mr-4 flex items-center justify-center flex-shrink-0">
                                        <i class="fas {{ $related['icon'] ?? 'fa-tools' }} text-white text-lg"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800 dark:text-white">{{ $related['name'] }}
                                        </h4>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">
                                            {{ $related['category'] ?? 'Tool' }}</p>
                                    </div>
                                </a>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400">No related tools yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- About Section --}}
        <section id="about-section" class="tool-section hidden">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">About This Tool</h2>
                <div class="prose dark:prose-invert max-w-none">
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        <strong>{{ $tool['name'] }}</strong>
                        {{ $tool['description'] ?? 'is a powerful tool designed to help you with your daily tasks.' }}
                    </p>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Whether you're a professional or a casual user, this tool is designed to be intuitive and easy
                        to use — no installs, no sign-up.
                    </p>

                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Why Use This Tool?</h3>
                    <ul class="list-disc list-inside space-y-2 text-gray-600 dark:text-gray-400 mb-6">
                        <li>Accurate, instant results</li>
                        <li>Simple and intuitive interface</li>
                        <li>Works on all devices</li>
                        <li>Completely free with no registration</li>
                        <li>Your data stays in your browser</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- How to Use Section --}}
        <section id="how-to-use-section" class="tool-section hidden">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">How to Use</h2>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div
                            class="step-indicator w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold mr-4 flex-shrink-0">
                            1</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Open the tool</h3>
                            <p class="text-gray-600 dark:text-gray-400">Click "Use Tool" above, or jump straight to the
                                Use Tool tab.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div
                            class="step-indicator w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold mr-4 flex-shrink-0">
                            2</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Enter your input</h3>
                            <p class="text-gray-600 dark:text-gray-400">Follow the on-screen fields. Results update as
                                you type — no submit button needed.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div
                            class="step-indicator w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold mr-4 flex-shrink-0">
                            3</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Get results</h3>
                            <p class="text-gray-600 dark:text-gray-400">See the breakdown instantly. Use Reset to start
                                over.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features Section --}}
        <section id="features-section" class="tool-section hidden">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Features</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="feature-card bg-gray-50 dark:bg-gray-900 rounded-xl p-5 border-l-4 border-purple-600">
                        <div class="flex items-center mb-3">
                            <div
                                class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-500 shadow-lg mr-4 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bolt text-white"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Fast Performance</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">Results calculate instantly in your browser, no
                            waiting on a server.</p>
                    </div>

                    <div class="feature-card bg-gray-50 dark:bg-gray-900 rounded-xl p-5 border-l-4 border-purple-600">
                        <div class="flex items-center mb-3">
                            <div
                                class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 shadow-lg mr-4 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-mobile-alt text-white"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Mobile Friendly</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">Works just as well on your phone as your desktop.
                        </p>
                    </div>

                    <div class="feature-card bg-gray-50 dark:bg-gray-900 rounded-xl p-5 border-l-4 border-purple-600">
                        <div class="flex items-center mb-3">
                            <div
                                class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 shadow-lg mr-4 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Privacy Focused</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">Your input never leaves your device.</p>
                    </div>

                    <div class="feature-card bg-gray-50 dark:bg-gray-900 rounded-xl p-5 border-l-4 border-purple-600">
                        <div class="flex items-center mb-3">
                            <div
                                class="tool-icon w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 shadow-lg mr-4 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-globe text-white"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">No Registration</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">Use it right away, no sign-up required.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ Section --}}
        <section id="faq-section" class="tool-section hidden">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Frequently Asked Questions</h2>

                <div class="space-y-4">
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <button
                            class="faq-question w-full text-left p-4 bg-gray-50 dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors flex justify-between items-center">
                            <span class="font-semibold text-gray-800 dark:text-white">How does this tool work?</span>
                            <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                        </button>
                        <div class="faq-answer p-4 border-t border-gray-200 dark:border-gray-700 hidden">
                            <p class="text-gray-600 dark:text-gray-400">It processes your input directly in your
                                browser and shows results instantly — nothing is sent to a server.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <button
                            class="faq-question w-full text-left p-4 bg-gray-50 dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors flex justify-between items-center">
                            <span class="font-semibold text-gray-800 dark:text-white">Is my data stored?</span>
                            <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                        </button>
                        <div class="faq-answer p-4 border-t border-gray-200 dark:border-gray-700 hidden">
                            <p class="text-gray-600 dark:text-gray-400">No. All calculations happen locally in your
                                browser and are never saved.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <button
                            class="faq-question w-full text-left p-4 bg-gray-50 dark:bg-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors flex justify-between items-center">
                            <span class="font-semibold text-gray-800 dark:text-white">Is this tool free?</span>
                            <i class="fas fa-chevron-down text-gray-500 transition-transform"></i>
                        </button>
                        <div class="faq-answer p-4 border-t border-gray-200 dark:border-gray-700 hidden">
                            <p class="text-gray-600 dark:text-gray-400">Yes, completely free with no registration
                                required.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        .tool-tab {
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .tool-tab.active {
            border-bottom-color: #7c3aed;
            color: #7c3aed;
            font-weight: 600;
        }

        .tool-section {
            display: none;
        }

        .tool-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.3;
            animation: blob-move 20s infinite;
        }

        @keyframes blob-move {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            25% {
                transform: translate(20px, -20px) scale(1.1);
            }

            50% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            75% {
                transform: translate(20px, 20px) scale(1.05);
            }
        }

        .step-indicator {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #7c3aed;
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateX(5px);
        }

        .tool-container {
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .tool-icon {
            transition: transform 0.3s ease;
        }

        .tool-icon:hover {
            transform: scale(1.1);
        }

        .tag-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        (function() {
            const toolTabs = document.querySelectorAll('.tool-tab');
            const toolSections = document.querySelectorAll('.tool-section');

            function activateTab(tabId) {
                toolTabs.forEach(t => t.classList.toggle('active', t.dataset.tab === tabId));
                toolSections.forEach(s => s.classList.toggle('active', s.id === `${tabId}-section`));
            }

            toolTabs.forEach(tab => {
                tab.addEventListener('click', () => activateTab(tab.dataset.tab));
            });

            // Hero buttons / "Launch Tool" link into the Use Tool tab specifically,
            // instead of relying on default anchor scrolling alone.
            document.querySelectorAll('[data-tab-link]').forEach(link => {
                link.addEventListener('click', (e) => {
                    activateTab(link.dataset.tabLink);
                });
            });

            // FAQ Accordion
            document.querySelectorAll('.faq-question').forEach(question => {
                question.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    const icon = this.querySelector('i');
                    answer.classList.toggle('hidden');
                    icon.classList.toggle('fa-chevron-down');
                    icon.classList.toggle('fa-chevron-up');
                });
            });

            // Copy link
            document.querySelector('[data-copy-link]')?.addEventListener('click', function() {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    const original = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    setTimeout(() => {
                        this.innerHTML = original;
                    }, 1500);
                });
            });
        })();
    </script>
</x-layout.public>
