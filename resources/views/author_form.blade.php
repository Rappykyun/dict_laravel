@extends('layout')

@section('title', isset($author) ? 'Edit Author' : 'Add Author')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">
                {{ isset($author) ? 'Edit Author' : 'Add Author' }}
            </h5>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ isset($author) ? route('authors.update', $author->id) : route('authors.store') }}"
                method="POST"
            >
                @csrf

                @if (isset($author))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Author Name
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="{{ old('name', $author->name ?? '') }}"
                        placeholder="Enter author name"
                        required
                    >
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('authors.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($author) ? 'Update Author' : 'Add Author' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection