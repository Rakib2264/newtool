<footer class="bg-gradient-to-b from-gray-800 to-gray-900 text-white pt-16 pb-8 mt-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
      {{-- Brand --}}
      <div>
        <div class="flex items-center mb-6">
          <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl shadow-lg">
            <i class="fas fa-toolbox text-white text-lg"></i>
          </div>
          <span class="ml-3 text-2xl font-black">ToolNester</span>
        </div>
        <p class="text-gray-400 mb-6 leading-relaxed">One Stop Free Tool Platform for developers, designers, and creators worldwide.</p>
        <div class="flex space-x-4">
          @foreach(['twitter','facebook','github','linkedin'] as $s)
            <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-purple-600 rounded-lg flex items-center justify-center transition-all duration-300 hover:scale-110 transform" aria-label="{{ $s }}">
              <i class="fab fa-{{ $s }}"></i>
            </a>
          @endforeach
        </div>
      </div>

      {{-- Quick Links --}}
      <div>
        <h3 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-link mr-2 text-purple-400"></i>Quick Links
        </h3>
        <ul class="space-y-3 text-gray-400">
          <li><a href="{{ route('home') }}" class="hover:text-white transition-colors duration-200 inline-block">→ Home</a></li>
          <li><a href="#" class="hover:text-white transition-colors duration-200 inline-block">→ All Tools</a></li>
          <li><a href="#" class="hover:text-white transition-colors duration-200 inline-block">→ Blog</a></li>
          <li><a href="{{ route('about') }}" class="hover:text-white transition-colors duration-200 inline-block">→ About Us</a></li>
        </ul>
      </div>

      {{-- Categories --}}
      <div>
        <h3 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-th-large mr-2 text-purple-400"></i>Categories
        </h3>
        <ul class="space-y-3 text-gray-400">
          @php
            $categories = config('tools.categories', [
              'developer' => 'Developer',
              'designer' => 'Designer',
              'converter' => 'Converter',
              'formatter' => 'Formatter',
              'generator' => 'Generator',
              'calculator' => 'Calculator',
            ]);
            $categories = array_slice($categories, 0, 5, true);
          @endphp
          
          @foreach($categories as $slug => $name)
            <li>
              <a href="{{ url('/?cat=' . $slug) }}" class="hover:text-white transition-colors duration-200 inline-block">
                → {{ $name }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      {{-- Newsletter --}}
      <div>
        <h3 class="text-lg font-bold mb-6 flex items-center">
          <i class="fas fa-envelope mr-2 text-purple-400"></i>Stay Updated
        </h3>
        <p class="text-gray-400 mb-5 leading-relaxed">Get notified when we add new tools and features.</p>
        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="flex flex-col space-y-3">
          @csrf
          <input type="email" name="email" required placeholder="Enter your email"
                 class="px-5 py-3 bg-gray-700 text-white rounded-xl focus:outline-none w-full focus:ring-2 focus:ring-purple-500 transition-all duration-200 border border-gray-600">
          <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 px-5 py-3 rounded-xl font-bold hover:shadow-lg transition-all duration-300 hover:scale-105 transform">
            <i class="fas fa-paper-plane mr-2"></i>Subscribe
          </button>
        </form>
      </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="pt-8 border-t border-gray-700 flex flex-col md:flex-row justify-between items-center">
      <p class="text-gray-400 text-sm mb-4 md:mb-0">© {{ date('Y') }} ToolNester. All rights reserved. All tools are 100% free forever.</p>
      <div class="flex space-x-6">
        <a href="{{ route('privacy') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-200 hover:underline">Privacy Policy</a>
        <a href="{{ route('terms') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-200 hover:underline">Terms of Service</a>
        <a href="{{ route('cookies') }}" class="text-gray-400 hover:text-white text-sm transition-colors duration-200 hover:underline">Cookie Policy</a>
      </div>
    </div>
  </div>
</footer>