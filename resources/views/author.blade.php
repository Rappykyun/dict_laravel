@extends('layout')

@section('title', 'Authors')

@section('content')
    <div class="card shadow-md">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Author List</h5>

            <div>
                <span class="badge bg-primary me-2">
                    Total Authors: {{ $authors->total() }}
                </span>
                <a href="{{ route('authors.create') }}" class="btn btn-success btn-sm">
                    + Add Author
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($authors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Author</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($authors as $author)
                                <tr>
                                    <td>{{ $author->name }}</td>
                                    <td>
                                        <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('authors.delete', $author->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this author?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $authors->links() }}
                </div>
            @else
                <div class="alert alert-info mb-0">
                    No authors found.
                </div>
            @endif
        </div>
    </div>
@endsection
