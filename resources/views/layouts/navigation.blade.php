<!-- Sidebar -->
<div class="h-screen w-64 bg-gray-900 text-white flex flex-col">
    
    <!-- Logo -->
    <div class="flex items-center justify-center py-6 border-b border-gray-700">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-12 w-auto">
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-6 space-y-4">
        <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-purple-600 transition">
            <span class="ml-2">Products</span>
        </a>

        <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-purple-600 transition">
            <span class="ml-2">Hi, {{ Auth::user()->name }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left flex items-center px-3 py-2 rounded-lg hover:bg-red-600 transition">
                <span class="ml-2">Logout</span>
            </button>
        </form>
    </nav>
</div>
