@extends('layout')

@section('title',
    isset($book) ? 'Edit Book' : 'Add Book')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5>{{ isset($book) ? 'Edit Book' : 'Add Book' }}</h5>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($book)
                ? route('books.update', $book->id)
                : route('books.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title ?? '') }}">
                </div>

                <div class="mb-3">
                    <label>Author</label>
                   <select name="author_id" class="form-select" required>
                    <option value="">Select Author</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}"
                            {{ (old('author_id') == $author->id) || (isset($book) && $book->author_id == $author->id) ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                   </select>
                </div>

                <div class="mb-3">
                    <label>Genre</label>
                    <input type="text" name="genre" class="form-control" value="{{ old('genre', $book->genre ?? '') }}">
                </div>

                <div class="mb-3">
                    <label>Publication Year</label>
                    <input
                        type="number"
                        name="publication_year"
                        class="form-control"
                        value="{{ old('publication_year', $book->publication_year ?? '') }}">
                </div>
                <div class="mb-3">
                    <label>Cover Image</label>
                    <input
                        type="file"
                        name="imgpath"
                        class="form-control"
                        accept="image/*">
                    @if (isset($book) && $book->img_path)
                        <img
                            src="{{ asset('storage/' . $book->img_path) }}"
                            alt="{{ $book->title }} cover"
                            class="mt-3 rounded"
                            style="height: 120px; object-fit: cover;">
                    @endif
                </div>
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
                <a href="{{ route('books') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@endsection
