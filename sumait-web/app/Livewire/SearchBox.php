<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\{Post,Event,Program,Page};
class SearchBox extends Component { public $q=''; public $results=[]; public function updatedQ(){ $q=trim($this->q); if(strlen($q)<2){ $this->results=[]; return; }
  $this->results = [
    'news'=> Post::published()->where('title','like',"%$q%")->take(5)->get(['title','slug'])->map(fn($i)=>['label'=>$i->title,'url'=>route('news.show',$i->slug)]),
    'events'=> Event::where('title','like',"%$q%") ->take(5)->get(['title','slug'])->map(fn($i)=>['label'=>$i->title,'url'=>route('events.show',$i->slug)]),
    'programs'=> Program::where('name','like',"%$q%") ->take(5)->get(['name','slug'])->map(fn($i)=>['label'=>$i->name,'url'=>route('programs',[ 'q'=>$i->name ])]),
    'pages'=> Page::where('title','like',"%$q%") ->take(5)->get(['title','slug'])->map(fn($i)=>['label'=>$i->title,'url'=>route('page',$i->slug)]),
  ]; }
  public function render(){ return view('livewire.search-box'); }
}

