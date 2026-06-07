<nav class="bg-black text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <div class="text-amber-600 font-bold text-2xl">Cafe Camellia</div>
        <div class="hidden md:flex space-x-6">
            <a href="/dashboard" class="hover:text-amber-600">Home</a>
            <a href="/posts" class="hover:text-amber-600">Post</a>
            <a href="/candidates" class="hover:text-amber-600">Candidates</a>
            <a href="/report" class="hover:text-amber-600">Report</a>
            <a href="{{ route('logout') }}" class="bg-amber-500 px-2 rounded-lg hover:bg-amber-600">Logout</a>
        </div>
        <button class="md:hidden focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
    </div>
</nav>
