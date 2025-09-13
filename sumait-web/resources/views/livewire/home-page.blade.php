@section('title', 'Welcome to '.config('app.name'))
@section('meta_description','Official portal for admissions, academics, research, and news.')
@push('meta')
  <script type="application/ld+json">{!! $jsonLd->toScript() !!}</script>
@endpush
<div>
  <div class="row g-3">
    <div class="col-lg-8">
      <h2 class="mb-3">Latest News</h2>
      <div class="list-group">
        @foreach($news as $post)
          <a class="list-group-item list-group-item-action" href="{{ route('news.show',$post->slug) }}">
            <h3 class="h5 mb-1">{{ $post->title }}</h3>
            <p class="mb-0 text-muted">{{ $post->excerpt }}</p>
          </a>
        @endforeach
      </div>
    </div>
    <div class="col-lg-4">
      <h2 class="mb-3">Upcoming Events</h2>
      <ul class="list-unstyled">
        @foreach($events as $ev)
          <li class="mb-2">
            <a href="{{ route('events.show',$ev->slug) }}" class="fw-semibold">{{ $ev->title }}</a>
            <div class="text-muted small">{{ $ev->starts_at->format('M d, Y H:i') }} • {{ $ev->location }}</div>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
</div>