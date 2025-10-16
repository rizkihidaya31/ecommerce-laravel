<header class="sticky top-0 z-50 navbar border-b border-gray-100">
<div class="container mx-auto px-4">
<div class="flex items-center justify-between py-4">
<a href="{{ route('user.index') }}" class="flex items-center space-x-2">
<span class="text-xl font-bold text-dark">Ecommerce Laravel</span>
</a>
<div class="hidden md:flex items-center space-x-8">
    <a href="{{ route('user.index', 1) }}" class="{{ Request()->routeIs('user.index') ? 'text-primary' : 'text-gray-600' }} hover:text-primary transition"> Home </a> 
    <a href="{{ route('user.history', Auth::user()->id ) }}" class="{{ request()->routeIs('user.history*') || request()->routeIs('user.detail.history') ? 'text-primary' : 'text-gray-600' }} hover:text-primary transition"> History </a> <a href="{{ route('user.logout') }}" class="text-gray-600 hover:text-red-600 transition">Logout</a>
  
</div>
<button class="md:hidden text-gray-600 focus:outline-none">
<i class="fas fa-bars text-xl"></i>
</button>
</div>
</div>
</header>