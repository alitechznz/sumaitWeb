<div>
    <h1 class="h3">Manage News</h1>
    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    <form wire:submit.prevent="save" class="card card-body mb-3">
      <div class="row g-2">
        <div class="col-md-6"><input class="form-control" wire:model="title" placeholder="Title" required></div>
        <div class="col-md-6"><input class="form-control" wire:model="published_at" type="datetime-local"></div>
        <div class="col-12"><textarea class="form-control" wire:model="excerpt" placeholder="Excerpt (optional)" rows="2"></textarea></div>
        <div class="col-12"><textarea class="form-control" wire:model="body" placeholder="Body (HTML allowed)" rows="6" required></textarea></div>
        <div class="col-12"><button class="btn btn-primary">Save</button></div>
      </div>
    </form>

    <table class="table table-striped">
      <thead><tr><th>Title</th><th>Published</th><th></th></tr></thead>
      <tbody>
        @foreach($items as $i)
          <tr>
            <td>{{ $i->title }}</td>
            <td>{{ optional($i->published_at)->format('Y-m-d H:i') }}</td>
            <td class="text-end">
              <button class="btn btn-sm btn-secondary" wire:click="edit({{ $i->id }})">Edit</button>
              <button class="btn btn-sm btn-danger" wire:click="delete({{ $i->id }})" onclick="return confirm('Delete?')">Delete</button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $items->links() }}
  </div>