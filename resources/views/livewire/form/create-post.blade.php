<div class="max-w-2xl mx-auto mt-10">
    <!-- Form Container -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        
        <!-- Header Section -->
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-xl font-semibold text-slate-900">Create New Post</h2>
            <p class="text-sm text-slate-500 mt-1">Fill in the details below to publish your content.</p>
        </div>

        <!-- Form Body -->
        <form wire:submit="save" class="p-8 space-y-6">
            
            <!-- Title Input -->
            <div class="space-y-2">
                <label for="title" class="block text-sm font-medium text-slate-700">
                    Post Title
                </label>
                <input 
                    type="text" 
                    id="title"
                    wire:model="title" 
                    placeholder="Enter a descriptive title"
                    class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-slate-900 text-sm transition-all focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none placeholder:text-slate-400"
                >
                @error('title') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Content Input -->
            <div class="space-y-2">
                <label for="content" class="block text-sm font-medium text-slate-700">
                    Content
                </label>
                <textarea 
                    id="content"
                    wire:model="content" 
                    rows="4"
                    placeholder="What's on your mind?"
                    class="block w-full px-4 py-3 bg-white border border-slate-200 rounded-lg text-slate-900 text-sm transition-all focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none placeholder:text-slate-400 resize-none"
                ></textarea>
                @error('content') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button 
                    type="submit" 
                    class="relative w-full inline-flex items-center justify-center px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg transition-all active:scale-[0.98] disabled:opacity-70 disabled:cursor-not-allowed group"
                    wire:loading.attr="disabled"
                >
                    <!-- Normal State -->
                    <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                        Save Post
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </span>

                    <!-- Loading State -->
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </span>
                </button>
            </div>
        </form>
    </div>
</div>