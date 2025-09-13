<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use App\Models\Event;
use Spatie\SchemaOrg\Schema;


class HomePage extends Component {
  public function render(){
    $news = Post::published()->latest('published_at')->take(6)->get();
    $events = Event::where('is_published',true)->where('starts_at','>=',now())->orderBy('starts_at')->take(6)->get();
    $jsonLd = Schema::Organization()->name(config('app.name'))->url(url('/'));
    return view('livewire.home-page', compact('news','events','jsonLd'))->layout('layouts.app');
  }
}
