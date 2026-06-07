<div class="overflow-x-auto">
    <table class="min-w-full bg-white border border-gray-200 shadow-md rounded-lg">
        <thead class="bg-amber-500 text-white">
            <tr>
                <th class="py-2 px-4 border-b">#</th>
                <th class="py-2 px-4 border-b">National ID</th>
                <th class="py-2 px-4 border-b">First Name</th>
                <th class="py-2 px-4 border-b">Last Name</th>
                <th class="py-2 px-4 border-b">Gender</th>
                <th class="py-2 px-4 border-b">Date of Birth</th>
                <th class="py-2 px-4 border-b">Post</th>
                <th class="py-2 px-4 border-b">Exam Date</th>
                <th class="py-2 px-4 border-b">Phone</th>
                <th class="py-2 px-4 border-b">Marks</th>
                @if($showActions ?? false)
                    <th class="py-2 px-4 border-b">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($candidates as $candidate)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border-b">{{ $loop->iteration }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->CandidateNationalId }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->FirstName }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->LastName }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->Gender }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->DateOfBirth }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->post->postName ?? 'N/A' }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->ExamDate }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->PhoneNumber }}</td>
                    <td class="py-2 px-4 border-b">{{ $candidate->Marks }}</td>
                    @if($showActions ?? false)
                        <td class="py-2 px-4 border-b space-x-2">
                            <button onclick="openEditCandidateModal(
                              '{{ $candidate->id }}',
                              '{{ $candidate->CandidateNationalId }}',
                              '{{ $candidate->FirstName }}',
                              '{{ $candidate->LastName }}',
                              '{{ $candidate->Gender }}',
                              '{{ $candidate->DateOfBirth }}',
                              '{{ $candidate->postId }}',
                              '{{ $candidate->ExamDate }}',
                              '{{ $candidate->PhoneNumber }}',
                              '{{ $candidate->Marks }}'
                            )" class="text-blue-600 hover:underline">Edit</button>
                            <form action="{{ route('deletecandidate') }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="candidateId" value="{{ $candidate->candidateId }}">
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this candidate?')" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @endforeach
            @if($candidates->isEmpty())
                <tr>
                    <td colspan="{{ ($showActions ?? false) ? 11 : 10 }}" class="text-center py-4 text-gray-500">No candidates found.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
