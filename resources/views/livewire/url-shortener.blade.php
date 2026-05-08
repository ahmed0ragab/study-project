<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Shorten your link
        </h2>
        <p class="mt-2 text-sm text-gray-600">
            Paste your long URL below to create a tiny, shareable link.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl">
        <div class="bg-white py-8 px-6 shadow-xl rounded-2xl border border-gray-100 sm:px-10">
            <form wire:submit='shorten'>
                <div class="relative flex items-center">
                    <!-- Icon Decoration -->
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.1 1.1m-2.12 2.12L6.46 7.46a5 5 0 107.07 7.07l1.1-1.1" />
                        </svg>
                    </div>

                    <input type="url" wire:model="originalUrl" name="originalUrl" required
                        placeholder="https://example.com/very-long-link-here"
                        class="block w-full pl-10 pr-3 py-4 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150">
                </div>

                <div>
                    <button type="submit"
                        class="w-full mt-2 flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition active:scale-95">
                        Shorten URL
                    </button>
                </div>
            </form>



            <!-- Result Section (Optional/Hidden by default) -->
            <div class="mt-6 p-4 bg-indigo-50 rounded-lg border border-indigo-100 flex items-center justify-between">
                <span class="text-indigo-700 font-medium truncate mr-4" id="shortUrlText">{{ $shortUrl }}</span>
                <button
                    wire:click='copy'
                    class="text-xs bg-white border border-indigo-200 text-indigo-600 px-3 py-1 rounded hover:bg-indigo-600 hover:text-white transition">
                    Copy
                </button>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-gray-400 uppercase tracking-widest font-semibold">
            Trusted by 10,000+ users
        </p>
    </div>
</div>
<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('copyToClipboard', (text) => {
        navigator.clipboard.writeText(text);
        alert('Copied!');
    });
});
</script>
