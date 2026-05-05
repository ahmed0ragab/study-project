<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TALL Stack 2026' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @livewireStyles
</head>
<body class="bg-slate-50 font-sans antialiased">
    
    <nav class="bg-white border-b border-slate-200 p-4">
        <h1 class="text-xl font-bold text-indigo-600">My TALL App</h1>
    </nav>

    <main class="max-w-4xl mx-auto py-10 px-4">
        <livewire:post.create />
    </main>

    @livewireScripts
</body>
</html>