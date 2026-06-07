<select name="postId" id="{{ $id ?? 'postId' }}"
    class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
    <option value="" disabled selected>Select Post</option>
    @forelse($posts as $post)
        <option value="{{ $post->postId }}">{{ $post->postName }}</option>
    @empty
        <option disabled>No posts available</option>
    @endforelse
</select>
