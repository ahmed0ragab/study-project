<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'link shortner' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles
</head>

<body>
    <div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center p-6">

      {{$slot}}

        <p class="mt-8 text-slate-400 text-sm">created by ahmed ragab</p>
    </div>
    @livewireScripts
</body>

</html>
