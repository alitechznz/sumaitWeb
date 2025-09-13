<?php

namespace App\Livewire\Admin;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post; use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class NewsTable extends Component { use WithPagination; public $title,$excerpt,$body,$published_at,$postId;
  public function save(){ $data=$this->validate(['title'=>'required|min:6','excerpt'=>'nullable|string|max:300','body'=>'required|min:20','published_at'=>'nullable|date']);
    $data['author_id']=Auth::id(); $data['slug']=Str::slug($data['title']);
    Post::updateOrCreate(['id'=>$this->postId],$data); $this->reset(['title','excerpt','body','published_at','postId']); session()->flash('ok','Saved'); }
  public function edit($id){ $p=Post::findOrFail($id); $this->fill($p->only('title','excerpt','body','published_at')); $this->postId=$p->id; }
  public function delete($id){ Post::findOrFail($id)->delete(); }
  public function render(){ $items=Post::latest('created_at')->paginate(20); return view('livewire.admin.news-table',compact('items'))->layout('layouts.app'); }
}