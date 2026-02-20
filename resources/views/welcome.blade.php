<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Sosmed BPVP Pangkep</title>

    <link rel="manifest" href="/build/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/pwa-192x192.png">
    <meta name="theme-color" content="#F59E0B">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen px-4">

    <div class="text-center max-w-md w-full bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <div class="mb-6 flex justify-center">
            <img src="/pwa-192x192.png" alt="Logo Tim Sosmed" class="w-24 h-24 rounded-2xl shadow-md">
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Sistem Manajemen Konten
        </h1>
        <p class="text-gray-500 mb-8">
            Tim Media Sosial BPVP Pangkep
        </p>

        <a href="/admin"
            class="block w-full py-3 px-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-xl transition duration-200 shadow-lg shadow-amber-500/30 transform hover:scale-[1.02]">
            Masuk ke Aplikasi
        </a>

        <div class="mt-8 text-xs text-gray-400">
            &copy; {{ date('Y') }} BPVP Pangkep Digital Team
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js');
        }
    </script>
</body>

</html>
