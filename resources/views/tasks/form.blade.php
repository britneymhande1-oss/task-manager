@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="h4 mb-3">{{ $task->exists ? 'Edit task' : 'New task' }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">Please fix the highlighted fields.</div>
        @endif

        <form method="POST" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
            @csrf
            @if ($task->exists) @method('PUT') @endif

            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" name="title" maxlength="255" required value="{{ old('title', $task->title) }}" class="form-control @error('title') is-invalid @enderror">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="description">Description (optional)</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required class="custom-select @error('status') is-invalid @enderror">
                    @foreach (['pending', 'completed'] as $option)
                        <option value="{{ $option }}" @selected(old('status', $task->status) === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary">{{ $task->exists ? 'Save changes' : 'Create task' }}</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-link">Cancel</a>
        </form>
    </div>
</div>
@endsection
