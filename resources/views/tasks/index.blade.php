@extends('layouts.app')

@section('content')
<form method="GET" class="form-row mb-3">
    <div class="col-sm-7 mb-2">
        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by title" aria-label="Search by title">
    </div>
    <div class="col-8 col-sm-3 mb-2">
        <select name="status" class="custom-select" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach (['pending', 'completed'] as $option)
                <option value="{{ $option }}" @selected(request('status') === $option)>{{ ucfirst($option) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4 col-sm-2 mb-2"><button class="btn btn-primary btn-block">Filter</button></div>
</form>

<ul class="list-group mb-3">
    @forelse ($tasks as $task)
        <li class="list-group-item task {{ $task->status == 'completed' ? 'done' : '' }}">
            <div class="d-flex align-items-start">
                <div class="flex-grow-1 text-break">
                    <h2 class="h6 mb-1 {{ $task->status == 'completed' ? 'text-muted' : '' }}">
                        @if ($task->status == 'completed') <del>{{ $task->title }}</del> @else {{ $task->title }} @endif
                    </h2>
                    @if ($task->description)
                        <p class="small mb-1">{{ $task->description }}</p>
                    @endif
                    <span class="badge badge-{{ $task->status == 'completed' ? 'success' : 'warning' }}">{{ ucfirst($task->status) }}</span>
                    <small class="text-muted ml-2">Created {{ $task->created_at->format('d M Y, H:i') }}</small>
                    <div class="d-flex flex-wrap mt-2">
                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mr-2">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success">{{ $task->status == 'completed' ? 'Mark pending' : 'Mark completed' }}</button>
                        </form>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary mr-2">Edit</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#deleteModal"
                            data-url="{{ route('tasks.destroy', $task) }}" data-title="{{ $task->title }}">Delete</button>
                    </div>
                </div>
            </div>
        </li>
    @empty
        <li class="list-group-item text-center py-5">
            No tasks found. <a href="{{ route('tasks.create') }}">Create a task</a>
        </li>
    @endforelse
</ul>

{{ $tasks->links('pagination::bootstrap-4') }}

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form method="POST" class="modal-content">
            @csrf @method('DELETE')
            <div class="modal-header"><h5 class="modal-title" id="deleteTitle">Delete task?</h5></div>
            <div class="modal-body text-break">“<strong></strong>” will be permanently deleted.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button class="btn btn-danger">Delete task</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#deleteModal').on('show.bs.modal', function (e) {
        const button = $(e.relatedTarget);
        $(this).find('form').attr('action', button.data('url'));
        $(this).find('strong').text(button.attr('data-title'));
    });
</script>
@endpush
