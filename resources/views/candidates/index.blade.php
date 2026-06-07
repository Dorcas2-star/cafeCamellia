@extends('layouts.app')

@section('title', 'Candidates Management')

@section('content')
  <!-- Hero Section -->
  <header class="bg-gray-100 py-16">
    <div class="container mx-auto px-4 text-center">
      <h1 class="text-3xl font-bold mb-4">Candidates Management System</h1>
      <p class="text-lg max-w-2xl mx-auto mb-8">Efficiently manage candidates applying for Cafe Camellia.</p>
      <button onclick="openModal('myform')" class="bg-amber-500 text-white px-6 py-3 rounded hover:bg-amber-600">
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
            @include('partials.post-select', ['id' => 'postId'])
            @error('postId') <p class="text-red-500">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="flex justify-end space-x-3">
          <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Save</button>
          <button type="button" onclick="closeModal('myform')"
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
          @include('partials.post-select', ['id' => 'editPostId'])
        </div>
      </div>

      <div class="flex justify-end space-x-3">
        <button type="submit" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Update</button>
        <button type="button" onclick="closeModal('editCandidateModal')"
          class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-200">Cancel</button>
      </div>
    </form>
  </div>

  <section class="px-4 py-8 bg-white">
    <div class="container mx-auto">
        <h2 class="text-xl font-semibold mb-4">List of Candidates</h2>
        @include('partials.candidates-table', ['candidates' => $candidates, 'showActions' => true])
    </div>
  </section>
@endsection

@push('scripts')
  @include('partials.modal-utils')
  <script>
    function openEditCandidateModal(
      id, nationalId, firstName, lastName, gender, dateOfBirth, postId, examDate, phoneNumber, marks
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

      openModal('editCandidateModal');
    }

    setupModalBackdropClose('myform');
    setupModalBackdropClose('editCandidateModal');
  </script>
@endpush
