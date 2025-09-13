@section('title','News')
<div>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">News</h1>
    <input wire:model.live.debounce.300ms="q" class="form-control w-auto" placeholder="Search news..." />
  </div>
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
    @foreach($items as $post)
      <div class="col">
        <div class="card h-100">
          <div class="card-body">
            <h3 class="h5"><a href="{{ route('news.show',$post->slug) }}">{{ $post->title }}</a></h3>
            <p class="text-muted">{{ Str::limit($post->excerpt,120) }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-3">{{ $items->links() }}</div>
</div>