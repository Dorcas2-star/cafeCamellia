<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Camellia - @yield('title', 'Candidate Management')</title>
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
    @include('partials.navbar')

    @yield('content')

    @hasSection('footer')
        @yield('footer')
    @endif

    @stack('scripts')
</body>

</html>
