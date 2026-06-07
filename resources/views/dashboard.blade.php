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
@vite(['resources/js/app.js','resources/css/app.css'])
</head>
<body class="bg-white text-black font-sans">
    <!-- Navigation -->
    <nav class="bg-black text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-amber-600 font-bold text-2xl">Cafe Camellia</div>
            <div class="hidden md:flex space-x-6">
                <a href="/dashboard" class="hover:text-amber-600">Home</a>
                <a href="/posts" class="hover:text-amber-600">Post</a>
                <a href="/candidates" class="hover:text-amber-600">Candidates</a>
                <a href="/report" class="hover:text-amber-600">Report</a>
                <form method="POST" action="{{route('logout')}}" class="inline">@csrf<button type="submit" class="bg-amber-500 px-2 rounded-lg hover:bg-amber-600">Logout</button></form>
               
            </div>
            <button class="md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-gray-100 py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Candidate Management System</h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">Efficiently manage interview results and candidate information for Cafe Camellia</p>
            <div class="space-x-4">
                <a href="#" class="bg-amber-600 text-white px-6 py-3 rounded-md font-medium hover:bg-amber-700 transition">View Candidates</a>
                <a href="#" class="border border-black px-6 py-3 rounded-md font-medium hover:bg-gray-200 transition">Add New</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto py-12 px-4">
        <section class="mb-16">
            <h2 class="text-3xl font-bold mb-8 text-center">About Cafe Camellia</h2>
            <div class="max-w-4xl mx-auto">
                <p class="mb-6 text-lg">Cafe Camellia is a high-end coffee shop that specializes in Breakfast, Coffee, Tea, pastries, Juices, Fruits and other delicious foods. It is currently located at M-Peace Plaza (Makuza Building, Kigali Rwanda) Car Free Zone area, Chic building, KCM building former UTC, MIC building, KBC building and Camellia Kisimenti.</p>
                <p class="mb-6 text-lg">They also have a wing of Camellia Catering Services. They recruit employees by using interview exam and take best candidate/s. They use file system (papers) to process and keep candidates' results, for that they have a problem of non-efficient security, accessibility and integrity of information storage and processing, not only that but also lack of efficient and easy way of reporting interview results.</p>
            </div>
        </section>


        <section class="grid md:grid-cols-3 gap-8 mb-16">
            <div class="bg-gray-100 p-6 rounded-lg shadow-sm">
                <div class="text-amber-600 mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Add Candidates</h3>
                <p>Easily add new candidates to the system with all necessary details including exam results.</p>
            </div>
            <div class="bg-gray-100 p-6 rounded-lg shadow-sm">
                <div class="text-amber-600 mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Manage Results</h3>
                <p>Update, view and manage candidate examination results with complete security.</p>
            </div>
            <div class="bg-gray-100 p-6 rounded-lg shadow-sm">
                <div class="text-amber-600 mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Generate Reports</h3>
                <p>Create comprehensive reports of interview results for easy decision making.</p>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-black text-white py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-2xl font-bold text-amber-600">Cafe Camellia</h3>
                    <p class="mt-2">High-end coffee shop and catering services</p>
                </div>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-amber-600">Privacy Policy</a>
                    <a href="#" class="hover:text-amber-600">Terms of Service</a>
                    <a href="#" class="hover:text-amber-600">Contact Us</a>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2023 Cafe Camellia. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>