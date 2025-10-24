<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | Page Not Found</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-9xl font-extrabold text-gray-800">404</h1>
        <p class="text-2xl font-semibold text-gray-600 mt-4">Oops! Page Not Found</p>
        <p class="text-gray-500 mt-2 mb-6">The page you’re looking for doesn’t exist or has been moved.</p>

        <a href="{{ url('/') }}"
           class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
            Go Back Home
        </a>
    </div>
</body>
<div> @yield('errorcontent2')</div>
</html>
