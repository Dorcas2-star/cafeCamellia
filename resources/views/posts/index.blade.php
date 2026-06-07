@extends('layouts.app')

@section('title', 'Posts Management')

@section('content')
    <!-- Hero Section -->
    <header class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-2xl md:text-2xl font-bold mb-4">Posts Management System</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">Efficiently manage post available for Cafe Camellia</p>
            <div class="space-x-4">
                <!-- Add NewPost Button -->
                <button onclick="openModal('addPostModal')"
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
                                <button onclick="openEditPostModal('{{ $post->postId }}', '{{ $post->postName }}')" 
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
                <button onclick="closeModal('addPostModal')"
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
                    <button type="button" onclick="closeModal('addPostModal')"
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
                <button onclick="closeModal('editPostModal')"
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
                    <button type="button" onclick="closeModal('editPostModal')"
                        class="ml-2 px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @include('partials.modal-utils')
    <script>
        function openEditPostModal(postId, postName) {
            document.getElementById('editPostId').value = postId;
            document.getElementById('editPostName').value = postName;
            openModal('editPostModal');
        }

        setupModalBackdropClose('addPostModal');
        setupModalBackdropClose('editPostModal');
    </script>
@endpush
