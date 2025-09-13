<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
class NewsShow extends Component { public string $slug; public Post $post;
  public function mount($slug){ $this->post = Post::where('slug',$slug)->published()->firstOrFail(); }
  public function render(){ return view('livewire.news-show')->layout('layouts.app'); }
}


