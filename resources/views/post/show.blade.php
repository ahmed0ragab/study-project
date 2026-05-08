<x-layouts.app>
    <div class="min-h-screen bg-slate-50 py-12 px-4 sm:px-6 lg:px-8">
    <article class="max-w-4xl mx-auto">
        
        <!-- Breadcrumbs / Meta Header -->
        <nav class="flex items-center gap-3 text-xs font-bold uppercase tracking-widest text-slate-400 mb-8">
            <a href="/posts" class="hover:text-indigo-600 transition-colors">Archive</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3"/></svg>
            <span class="text-slate-900 underline decoration-indigo-500 decoration-2 underline-offset-4">Entry Details</span>
        </nav>

        <!-- Main Content Card -->
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">
            
            <!-- Technical Sidebar/Header Info -->
            <div class="grid grid-cols-1 md:grid-cols-4 border-b border-slate-100">
                <div class="md:col-span-3 p-8 md:p-12">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tighter leading-none mb-6">
                        {{ $post->title }}
                    </h1>
                    
                    <div class="flex flex-wrap gap-6 text-sm text-slate-500 font-medium">
                        <div class="flex items-center gap-2">
                            <span class="text-indigo-600 uppercase text-[10px] font-black tracking-tighter">Published</span>
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-indigo-600 uppercase text-[10px] font-black tracking-tighter">Read Time</span>
                            <span>4 min</span>
                        </div>
                    </div>
                </div>
                
                <!-- Industrial ID Badge Area -->
                <div class="bg-slate-50 p-8 flex flex-col justify-center border-l border-slate-100">
                    <span class="text-[10px] font-mono uppercase text-slate-400 mb-1">Entry ID</span>
                    <span class="font-mono text-sm font-bold text-slate-900">#{{ str_pad($post->id, 6, '0', STR_PAD_LEFT) }}</span>
                    <div class="mt-4 h-1 w-8 bg-slate-900"></div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8 md:p-12 prose prose-slate max-w-none prose-headings:font-black prose-headings:tracking-tighter">
                <p class="text-xl text-slate-600 leading-relaxed italic border-l-4 border-indigo-500 pl-6 mb-8">
                    {{ Str::limit($post->content, 100) }}
                </p>

                <div class="text-slate-700 leading-8 space-y-6">
                    {{ $post->content }}
                </div>
            </div Production Entryv>

            <!-- Footer Actions -->
            <div class="bg-slate-50/50 px-8 py-6 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button class="text-slate-400 hover:text-indigo-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    </button>
                </div>
                <a href="/posts/{{ $post->id }}/edit" class="text-xs font-bold text-slate-400 uppercase tracking-tighter">
                   edit post
                </a>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-between items-center text-sm font-bold uppercase tracking-widest">
            <a href="#" class="text-slate-400 hover:text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="2"/></svg>
                Previous
            </a>
            <a href="#" class="text-slate-900 hover:text-indigo-600 flex items-center gap-2">
                Next
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="2"/></svg>
            </a>
        </div>

    </article>
</div>
</x-layouts.app>