@section('title',$post->title)
@section('meta_description', Str::limit($post->excerpt,160))
@push('meta')
  <meta property="og:title" content="{{ $post->title }}" />
  <meta property="og:type" content="article" />
@endpush
<article class="content">
  <h1 class="display-6">{{ $post->title }}</h1>
  <div class="text-muted mb-3">Published {{ $post->published_at->diffForHumans() }}</div>
  <div class="prose">{!! $post->body !!}</div>
</article>
