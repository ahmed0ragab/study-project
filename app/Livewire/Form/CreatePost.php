<?php

namespace App\Livewire\Form;

use App\Models\Post;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CreatePost extends Component
{
    #[Validate(
        'required|min:6',
        message: [
            'title.required' => 'Please enter the title.',
            'title.min' => 'The title must be at least 6 characters.'
        ]
    )]
    public $title = '';

    #[Validate(
        'required|min:3',
        message: [
            'content.required' => 'Content is required.',
            'content.min' => 'Content must be at least 3 characters.'
        ]
    )]
    public $content = "";

    public function save()
    {
        // validate the data
        $this->validate();
        // create data in DB
        Post::create(
            $this->only('title', 'content')
        );

        //redirect user 
        return $this->redirect('/posts');
    }


    public function render()
    {
        return view('livewire.form.create-post');
    }
}
