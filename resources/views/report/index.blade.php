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
                <form method="POST" action="{{route('logout')}}" class="inline">@csrf<button type="submit" class="bg-amber-500 px-2 rounded-lg hover:bg-amber-600">Logout</button></form>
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

    <!-- Hero Section -->
    <header class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-2xl md:text-2xl font-bold mb-4">Coffee Camellia Report</h1>
            
            <form action="{{route('report')}}" method="get" class="flex flex-row justify-center gap-10">
                <div>
                    <h1>Filter by Post</h1>
                    <select name="postId" id="postId"
                  class="w-full mt-1 border border-gray-300 rounded px-3 py-2 focus:ring-amber-600 focus:outline-none">
                  <option value="" disabled selected>Select Post</option>
                  @forelse($posts as $post)
                  <option value="{{$post->postId}}">{{$post->postName}}</option>
                  @empty
                  <option disabled>No posts available</option>
                  @endforelse
                </select>
                </div>
             <div class="mt-8">
                 <button class="bg-amber-500 text-white w-[150px] p-1 rounded-md">Filter</button>
             </div>
            </form>
        </div>
        
  <section class="px-4 py-8 mt-10 bg-white">
    <div class="container mx-auto">
        <div class="flex flex-row justify-between items-center mb-10 ml-[550px]">
            <button class="bg-amber-500 text-white w-[150px] p-1 rounded-md" id="print">Print Report</button>
        </div>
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
                    </tr>
                </thead>
                <tbody>
                    @foreach ($result as $candidate)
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
                        </tr>
                    @endforeach
                    @if($result->isEmpty())
                        <tr>
                            <td colspan="11" class="text-center py-4 text-gray-500">No candidates found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
  </section>

    </header>

  
<script>
    let print = document.getElementById("print")
    print.addEventListener("click",()=>{
        window.print()
    })
</script>
</body>
</html>