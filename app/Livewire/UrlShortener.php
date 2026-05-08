<?php

namespace App\Livewire;
use App\Models\Link;
use App\Services\Base62;
use Livewire\Attributes\Validate;
use Livewire\Component;

class UrlShortener extends Component
{
    #[Validate('required', 'url')]
    public $originalUrl = '';

    public $shortUrl = '';
            public function shorten()
    {
        $this->validate();

        // 1. Save URL first
        $link = Link::create([
            'original_url' => $this->originalUrl,
        ]);

        // 2. Convert ID → Base62
        $code = Base62::encode($link->id);

        // 3. Save short code
        $link->update([
            'short_code' => $code
        ]);

        // 4. Return full URL
        $this->shortUrl = url($code);
    }
   public function copy()
{
    $this->dispatch('copyToClipboard', $this->shortUrl);
}
    public function render()
    {
        return view('livewire.url-shortener');
    }
}
