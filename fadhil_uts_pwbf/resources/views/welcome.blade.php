<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-black text-gray-200 flex items-center justify-center h-screen">
    <div class="bg-[#111] rounded-xl shadow-lg p-10 w-full max-w-md text-center border border-gray-800">
        <h1 class="text-3xl font-bold text-white mb-2">Laravel</h1>
        <h2 class="text-xl font-semibold text-amber-500 mb-6">Dashboard</h2>
        <p class="text-gray-400 mb-8">Silakan login atau daftar untuk mengakses sistem UTS.</p>

        <div class="space-y-4">
            <a href="{{ url('/admin/login') }}" 
               class="block w-full py-2 bg-amber-600 hover:bg-amber-700 text-white font-semibold rounded-lg transition">
               Login
            </a>
            <a href="{{ url('/admin/register') }}" 
               class="block w-full py-2 bg-gray-700 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
               Register
            </a>
        </div>

        <div class="mt-8 text-sm text-gray-500">
            <p>© {{ date('Y') }} Sistem UTS Filament</p>
        </div>
    </div>
</body>
</html>
