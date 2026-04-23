<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md p-4 mb-8">
        <div class="container mx-auto flex justify-between">
            <a href="/" class="text-xl font-bold">Simple Shop</a>
            <a href="/admin/products" class="text-blue-500">Admin Dashboard</a>
        </div>
    </nav>
    <main class="container mx-auto px-4">
        @yield('content')
    </main>
</body>
</html>
