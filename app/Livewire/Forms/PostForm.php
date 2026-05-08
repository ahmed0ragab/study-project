<?php
 
namespace App\Livewire\Forms;
 
use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Post;
 
class PostForm extends Form
{
    public ?Post $post;
 
    #[Validate('required|min:5')]
    public $title = '';
 
    #[Validate('required|min:5')]
    public $content = '';

    public function setPost(Post $post)
    {
        $this->post = $post;
 
        $this->title = $post->title;
 
        $this->content = $post->content;
    }
 
    public function store()
    {
        $this->validate();
 
        Post::create($this->only(['title', 'content']));
    }
 
    public function update()
    {
        $this->validate();
 
        $this->post->update(
            $this->only(['title', 'content'])
        );
    }
}
