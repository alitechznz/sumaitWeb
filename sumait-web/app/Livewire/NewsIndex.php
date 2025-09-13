<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;
class NewsIndex extends Component {
    use WithPagination; public $q=''; protected $queryString=['q'];
  public function render(){
    $items = Post::published()->when($this->q, fn($qq)=>$qq->whereFullText(['title','excerpt','body'],$this->q))->latest('published_at')->paginate(12);
    return view('livewire.news-index',compact('items'))->layout('layouts.app');
  }
}

