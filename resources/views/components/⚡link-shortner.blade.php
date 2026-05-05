<?php

use Livewire\Component;

new class extends Component
{
        public $shortUrl =true ;
};
?>

   <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-slate-100 p-8 md:p-12">

        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight mb-2">Shorten your links</h1>
            <p class="text-slate-500 text-sm">Paste your long URL below to create a shareable link.</p>
        </div>

        <!-- Input Section -->
        <form action="#" class="space-y-4" method="post">
            @csrf
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                </div>
                <input
                    type="url"
                    placeholder="https://example.com/very-long-link..."
                    class="block w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 text-slate-900 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none"
                >
            </div>

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-4 rounded-xl shadow-lg transition-all active:scale-[0.98]">
                Shorten URL
            </button>
        </form>

        <!-- Result Model (Conditional Display) -->
        @if($shortUrl)
        <div x-data="{ copied: false }" class="mt-8 p-6 bg-emerald-50 border border-emerald-100 rounded-xl animate-in fade-in zoom-in duration-300">
            <label class="block text-xs font-bold text-emerald-700 uppercase tracking-widest mb-2">Your Short Link</label>

            <div class="flex items-center gap-2">
                <input
                    type="text"
                    readonly
                    {{-- value="{{ $shortUrl }}" --}}
                    class="w-full bg-white border-none text-emerald-900 font-medium py-3 px-4 rounded-lg focus:ring-0"
                >

                <button

                    type="button"
                    :class="copied ? 'bg-emerald-600' : 'bg-slate-800'"
                    class="px-6 py-3 text-white font-medium rounded-lg transition-all hover:opacity-90 flex items-center gap-2 shrink-0"
                >
                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                    <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <svg x-show="copied" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </div>
        </div>
        @endif
    </div>
