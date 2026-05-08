<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Link Shortener' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-[#F8FAFC] antialiased">
    <div class="min-h-screen flex flex-col items-center py-12 px-4 sm:px-6 lg:px-8">

        <!-- Header Section -->
        <header class="w-full max-w-3xl mb-10">
            <h1 class="text-sm font-bold tracking-widest text-indigo-600 uppercase">Archive</h1>
            <div class="h-1 w-12 bg-slate-900 mt-2"></div>
        </header>

        <!-- Posts Container -->
        <div class="w-full max-w-3xl space-y-6">
            @foreach ($posts as $post)
                <article
                    class="group relative bg-white border border-slate-200 rounded-2xl p-8 transition-all hover:shadow-md hover:border-slate-300">
                    <div class="flex flex-col gap-2">
                        <h2
                            class="text-2xl font-extrabold text-slate-900 tracking-tight group-hover:text-indigo-600 transition-colors">
                            {{ $post->title }}
                        </h2>

                        <div class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-4">
                            <span>created at t |
                                {{ \Carbon\Carbon::parse($post->created_at)->format('d M Y h:i A') }}</span>
                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                            {{-- <span>{{ now()->format('M Y') }}</span> --}}
                        </div>

                        <p class="text-slate-600 leading-relaxed">
                            {{ Str::limit($post->content,100) }}
                        </p>
                    </div>

                    <!-- Subtle Industrial Accent -->
                    <a href="/post/{{ $post->id }}">
                        <div class="absolute top-0 right-0 p-4 opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        <div class="w-full max-w-3xl mt-6">
            {{ $posts->links() }}
        </div>

        <!-- Footer -->
        <footer class="mt-auto pt-12">
            <div class="flex flex-col items-center gap-2">
                <div class="h-px w-8 bg-slate-200"></div>
                <p class="text-xs font-bold tracking-tighter text-slate-400 uppercase">
                    Created by <span class="text-slate-900">Ahmed Ragab</span>
                </p>
            </div>
        </footer>
    </div>
</body>

</html>
