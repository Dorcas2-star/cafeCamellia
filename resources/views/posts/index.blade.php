<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Camellia - Candidate Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: {
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
</head>

<body class="bg-white text-black font-sans">
    <!-- Navigation -->
    <nav class="bg-black text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-amber-600 font-bold text-2xl">Cafe Camellia</div>
            <div class="hidden md:flex space-x-6">
                <a href="/dashboard" class="hover:text-amber-600">Home</a>
                <a href="/candidates" class="hover:text-amber-600">Candidates</a>
                <a href="/posts" class="hover:text-amber-600">Post</a>
                <a href="/report" class="hover:text-amber-600">Report</a>
                <a href="{{route('logout')}}" class="bg-amber-500 px-2 rounded-lg hover:bg-amber-600">Logout</a>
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

    <!-- Notifications -->
    @if(session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mx-4 mt-4" role="alert">
        {{ session('success') }}
      </div>
    @endif
    @if($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mx-4 mt-4" role="alert">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <!-- Hero Section -->
    <header class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-2xl md:text-2xl font-bold mb-4">Posts Management System</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">Efficiently manage post available for Cafe Camellia</p>
            <div class="space-x-4">
                <!-- Add NewPost Button -->
                <button onclick="openAddModal()"
                    class="bg-amber-600 text-white px-6 py-3 rounded-md font-medium hover:bg-amber-700 transition">
                    Add New Post
                </button>
            </div>
        </div>
    </header>

    <section class="mt-10">
        <div class="container mx-auto px-4">
            <div class="flex justify-center">
                <table class="table-auto border-collapse border border-gray-300 w-full max-w-3xl">
                    <thead>
                        <tr class="bg-amber-600 text-white">
                            <th class="border border-gray-300 px-4 py-2">Post Name</th>
                            <th class="border border-gray-300 px-4 py-2">Posted Date</th>
                            <th colspan="2" class="border border-gray-300 px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $post)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $post->postName }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $post->created_at->format('y/m/d') }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button onclick="openEditModal('{{ $post->postId }}', '{{ $post->postName }}')" 
                                    class="text-blue-500 hover:text-blue-700">
                                    Update
                                </button>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <form action="{{ route('deletepost') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                    @csrf
                                    @method('delete')
                                    <input type="hidden" name="postId" value="{{ $post->postId }}">
                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="border border-gray-300 px-4 py-2 text-center text-gray-500">No post added</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Add Post Modal -->
    <div id="addPostModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-amber-600">Add New Post</h2>
                <button onclick="closeAddModal()"
                    class="text-black hover:text-red-600 text-xl font-bold">&times;</button>
            </div>
            <form action="{{route('newpost')}}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="post_name" class="block text-sm font-medium text-gray-700">Post Name</label>
                    <input type="text" minlength="5" name="postName" id="post_name" required
                        class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-600">
                    @error("postName")
                        <p class="text-red-500">{{$message}}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Save</button>
                    <button type="button" onclick="closeAddModal()"
                        class="ml-2 px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Post Modal -->
    <div id="editPostModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-amber-600">Edit Post</h2>
                <button onclick="closeEditModal()"
                    class="text-black hover:text-red-600 text-xl font-bold">&times;</button>
            </div>
            <form id="editPostForm" action="{{ route('updatepost') }}" method="POST">
                @csrf
                @method('put')
                <input type="hidden" name="postId" id="editPostId">
                <div class="mb-4">
                    <label for="editPostName" class="block text-sm font-medium text-gray-700">Post Name</label>
                    <input type="text" minlength="5" name="postName" id="editPostName" required
                        class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-600">
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Update</button>
                    <button type="button" onclick="closeEditModal()"
                        class="ml-2 px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add Post Modal Functions
        function openAddModal() {
            document.getElementById('addPostModal').classList.remove('hidden');
            document.getElementById('addPostModal').classList.add('flex');
        }

        function closeAddModal() {
            document.getElementById('addPostModal').classList.remove('flex');
            document.getElementById('addPostModal').classList.add('hidden');
        }

        // Edit Post Modal Functions
        function openEditModal(postId, postName) {
            document.getElementById('editPostId').value = postId;
            document.getElementById('editPostName').value = postName;
            document.getElementById('editPostModal').classList.remove('hidden');
            document.getElementById('editPostModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editPostModal').classList.remove('flex');
            document.getElementById('editPostModal').classList.add('hidden');
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target === document.getElementById('addPostModal')) {
                closeAddModal();
            }
            if (e.target === document.getElementById('editPostModal')) {
                closeEditModal();
            }
        });
    </script>

</body>
</html>