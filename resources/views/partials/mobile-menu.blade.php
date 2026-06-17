<div id="mobileMenu" class="hidden md:hidden fixed inset-0 z-40 bg-white dark:bg-gray-900">
  <div class="flex flex-col h-full">
    <div class="flex justify-between items-center p-5 border-b dark:border-gray-800">
      <div class="flex items-center space-x-2">
        <div class="flex items-center justify-center w-9 h-9 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg pulse-glow">
          <i class="fas fa-toolbox text-white"></i>
        </div>
        <span class="text-lg font-bold text-gray-800 dark:text-white">ToolNester</span>
      </div>
      <button data-action="close-mobile-menu" class="touch-target p-2 text-gray-500 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg" aria-label="Close menu">
        <i class="fas fa-times text-2xl"></i>
      </button>
    </div>

    <nav class="flex-1 p-6 space-y-4">
      <a href="{{ route('home') }}"        class="block text-lg font-semibold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 p-3 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg"><i class="fas fa-home w-6 mr-3"></i>Home</a>
      <a href="#" class="block text-lg font-semibold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 p-3 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg"><i class="fas fa-tools w-6 mr-3"></i>All Tools</a>
      <a href="#" data-action="open-sidebar" class="block text-lg font-semibold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 p-3 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg"><i class="fas fa-th-large w-6 mr-3"></i>Categories</a>
      <a href="#"  class="block text-lg font-semibold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400 transition-colors duration-200 p-3 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg"><i class="fas fa-blog w-6 mr-3"></i>Blog</a>
    </nav>

    <div class="p-5 border-t dark:border-gray-800 space-y-3">
      <a href="{{ route('login') }}"    class="block text-center w-full py-3.5 text-gray-800 dark:text-white font-semibold border-2 border-gray-300 dark:border-gray-700 rounded-xl hover:border-purple-500 dark:hover:border-purple-500 transition-all duration-200 hover:shadow-md">Login</a>
      <a href="{{ route('register') }}" class="block text-center w-full py-3.5 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 hover:scale-105 transform">Sign Up</a>
    </div>
  </div>
</div>
