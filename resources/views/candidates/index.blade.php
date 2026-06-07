<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
  <!-- Navbar -->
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
    </div>
  </nav>

  <!-- Notifications -->
  @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mx-4 mt-4" role="alert">
      {{ session('success') }}
    </div>
  @endif
  @if($errors->has('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mx-4 mt-4" role="alert">
      {{ $errors->first('error') }}
    </div>
  @endif

  <!-- Hero Section -->
  <header class="bg-gray-100 py-16">
    <div class="container mx-auto px-4 text-center">
      <h1 class="text-3xl font-bold mb-4">Candidates Management System</h1>
      <p class="text-lg max-w-2xl mx-auto mb-8">Efficiently manage candidates applying for Cafe Camellia.</p>
      <button onclick="showcandidateform()" class="bg-amber-500 text-white px-6 py-3 rounded hover:bg-amber-600">
        Add New Candidate
      </button>
    </div>

    <!-- Add Candidate Form Section -->
    <div id="myform" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
      <form action="{{ route('newcandidateadded') }}" method="POST" class="bg-white p-6 rounded shadow-md w-full max-w-3xl">
        @csrf
        <div class="flex flex-wrap -mx-2 mb-4">
          <div class="w-full md:w-1/2 px-2">
            <label for="NationalId" class="block text-sm font-medium text-gray-700">National ID</label>
            <input type="number" name="CandidateNationalId" id="NationalId" minlength="5" required
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('CandidateNationalId') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>

          <div class="w-full md:w-1/2 px-2">
            <label for="FirstName" class="block text-sm font-medium text-gray-700">First Name</label>
            <input type="text" name="FirstName" id="FirstName" required
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('FirstName') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap -mx-2 mb-4">
          <div class="w-full md:w-1/2 px-2">
            <label for="LastName" class="block text-sm font-medium text-gray-700">Last Name</label>
            <input type="text" name="LastName" id="LastName" required
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('LastName') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>

          <div class="w-full md:w-1/2 px-2">
            <label for="DateOfBirth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
            <input type="date" name="DateOfBirth" id="DateOfBirth" required
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('DateOfBirth') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap -mx-2 mb-4">
          <div class="w-full md:w-1/2 px-2">
            <label for="ExamDate" class="block text-sm font-medium text-gray-700">Exam Date</label>
            <input type="date" name="ExamDate" id="ExamDate" required
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('ExamDate') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>

          <div class="w-full md:w-1/2 px-2">
            <label for="PhoneNumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
            <input type="tel" name="PhoneNumber" id="PhoneNumber" required pattern="[0-9]{5,10}"
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('PhoneNumber') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap -mx-2 mb-4">
          <div class="w-full md:w-1/2 px-2">
            <label for="Marks" class="block text-sm font-medium text-gray-700">Marks</label>
            <input type="number" name="Marks" id="Marks" required min="0"
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
            @error('Marks') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>

          <div class="w-full md:w-1/2 px-2">
            <label for="Gender" class="block text-sm font-medium text-gray-700">Gender</label>
            <select name="Gender" id="Gender"
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
              <option value="" disabled selected>Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
            @error('Gender') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex flex-wrap -mx-2 mb-4">
          <div class="w-full md:w-1/2 px-2">
            <label for="postId" class="block text-sm font-medium text-gray-700">Post</label>
            <select name="postId" id="postId"
              class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
              <option value="" disabled selected>Select Post</option>
              @forelse($posts as $post)
              <option value="{{$post->postId}}">{{$post->postName}}</option>
              @empty
              <option disabled>No posts available</option>
              @endforelse
            </select>
            @error('postId') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex justify-end space-x-3">
          <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Save</button>
          <button type="button" onclick="hidecandidateform()"
            class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
        </div>
      </form>
    </div>
  </header>

  <!-- Edit Candidate Form Section -->
  <div id="editCandidateModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
    <form id="editCandidateForm" action="{{ route('updatecandidate') }}" method="POST" class="bg-white p-6 rounded shadow-md w-full max-w-3xl">
      @csrf
      @method('PUT')
      <input type="hidden" name="id" id="id">
      <div class="flex flex-wrap -mx-2 mb-4">
        <div class="w-full md:w-1/2 px-2">
          <label for="editNationalId" class="block text-sm font-medium text-gray-700">National ID</label>
          <input type="number" name="CandidateNationalId" id="editNationalId" minlength="5" required
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>

        <div class="w-full md:w-1/2 px-2">
          <label for="editFirstName" class="block text-sm font-medium text-gray-700">First Name</label>
          <input type="text" name="FirstName" id="editFirstName" required
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>
      </div>

      <div class="flex flex-wrap -mx-2 mb-4">
        <div class="w-full md:w-1/2 px-2">
          <label for="editLastName" class="block text-sm font-medium text-gray-700">Last Name</label>
          <input type="text" name="LastName" id="editLastName" required
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>

        <div class="w-full md:w-1/2 px-2">
          <label for="editDateOfBirth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
          <input type="date" name="DateOfBirth" id="editDateOfBirth" required
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>
      </div>

      <div class="flex flex-wrap -mx-2 mb-4">
        <div class="w-full md:w-1/2 px-2">
          <label for="editExamDate" class="block text-sm font-medium text-gray-700">Exam Date</label>
          <input type="date" name="ExamDate" id="editExamDate" required
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>

        <div class="w-full md:w-1/2 px-2">
          <label for="editPhoneNumber" class="block text-sm font-medium text-gray-700">Phone Number</label>
          <input type="tel" name="PhoneNumber" id="editPhoneNumber" required pattern="[0-9]{5,10}"
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>
      </div>

      <div class="flex flex-wrap -mx-2 mb-4">
        <div class="w-full md:w-1/2 px-2">
          <label for="editMarks" class="block text-sm font-medium text-gray-700">Marks</label>
          <input type="number" name="Marks" id="editMarks" required min="0"
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none" />
        </div>

        <div class="w-full md:w-1/2 px-2">
          <label for="editGender" class="block text-sm font-medium text-gray-700">Gender</label>
          <select name="Gender" id="editGender"
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>
      </div>

      <div class="flex flex-wrap -mx-2 mb-4">
        <div class="w-full md:w-1/2 px-2">
          <label for="editPostId" class="block text-sm font-medium text-gray-700">Post</label>
          <select name="postId" id="editPostId"
            class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
            @forelse($posts as $post)
            <option value="{{$post->postId}}">{{$post->postName}}</option>
            @empty
            <option disabled>No posts available</option>
            @endforelse
          </select>
        </div>
      </div>

      <div class="flex justify-end space-x-3">
        <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Update</button>
        <button type="button" onclick="closeEditCandidateModal()"
          class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
      </div>
    </form>
  </div>

  <section class="px-4 py-8 bg-white">
    <div class="container mx-auto">
        <h2 class="text-xl font-semibold mb-4">List of Candidates</h2>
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
                        <th class="py-2 px-4 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($candidates as $candidate)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b">{{ $loop->iteration}}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->CandidateNationalId}}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->FirstName }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->LastName }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->Gender }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->DateOfBirth }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->post->postName ?? 'N/A' }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->ExamDate }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->PhoneNumber }}</td>
                            <td class="py-2 px-4 border-b">{{ $candidate->Marks }}</td>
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
                        </tr>
                    @endforeach
                    @if($candidates->isEmpty())
                        <tr>
                            <td colspan="11" class="text-center py-4 text-gray-500">No candidates found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
  </section>

</body>

<script>
  // Add Candidate Form Functions
  function showcandidateform() {
    document.getElementById('myform').classList.remove('hidden');
    document.getElementById('myform').classList.add('flex');
  }

  function hidecandidateform() {
    document.getElementById('myform').classList.remove('flex');
    document.getElementById('myform').classList.add('hidden');
  }

  // Edit Candidate Form Functions
  function openEditCandidateModal(
    id, 
    nationalId, 
    firstName, 
    lastName, 
    gender, 
    dateOfBirth, 
    postId, 
    examDate, 
    phoneNumber, 
    marks
  ) {
    document.getElementById('id').value = id;
    document.getElementById('editNationalId').value = nationalId;
    document.getElementById('editFirstName').value = firstName;
    document.getElementById('editLastName').value = lastName;
    document.getElementById('editGender').value = gender;
    document.getElementById('editDateOfBirth').value = dateOfBirth;
    document.getElementById('editPostId').value = postId;
    document.getElementById('editExamDate').value = examDate;
    document.getElementById('editPhoneNumber').value = phoneNumber;
    document.getElementById('editMarks').value = marks;
    
    document.getElementById('editCandidateModal').classList.remove('hidden');
    document.getElementById('editCandidateModal').classList.add('flex');
  }

  function closeEditCandidateModal() {
    document.getElementById('editCandidateModal').classList.remove('flex');
    document.getElementById('editCandidateModal').classList.add('hidden');
  }

  // Close modals when clicking outside
  document.addEventListener('click', function(e) {
    if (e.target === document.getElementById('myform')) {
      hidecandidateform();
    }
    if (e.target === document.getElementById('editCandidateModal')) {
      closeEditCandidateModal();
    }
  });
</script>

</html>