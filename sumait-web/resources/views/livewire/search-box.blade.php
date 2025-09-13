<div class="position-relative">
    <input wire:model.live.debounce.300ms="q" class="form-control" placeholder="Search site..." aria-label="Search" />
    @if(!empty($results))
      <div class="position-absolute bg-white border rounded w-100 mt-1 shadow" style="z-index:1000;">
        @foreach($results as $group=>$items)
          @if(count($items))
            <div class="px-3 pt-2 text-uppercase small text-muted">{{ $group }}</div>
            @foreach($items as $item)
              <a class="dropdown-item" href="{{ $item['url'] }}">{{ $item['label'] }}</a>
            @endforeach
            <hr class="my-1" />
          @endif
        @endforeach
      </div>
    @endif
  </div>