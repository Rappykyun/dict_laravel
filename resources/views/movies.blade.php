@extends('layout')
@section('title', 'User Movies')

<?php session()->put('operationname', 'movies'); ?>
@section('content')
    @php
    $movies = [
        [
            'title' => 'Inception',
            'director' => 'Christopher Nolan',
            'year' => 2010,
            'genre' => 'Sci-Fi',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQC0J0IKeAxdnCKSdAUNTmHmuwdQGrLCcdXHM3TqrXK_jjhFSw0WiYa8dpb4YXufJ4dYTtbQw&s=10',
        ],
        [
            'title' => 'Interstellar',
            'director' => 'Christopher Nolan',
            'year' => 2014,
            'genre' => 'Sci-Fi',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQwe3KLfBIB1nv-HPxhjI3i3TZdgx1ysBCZv7fosqZwKiNJQT_YaE0f63OMnhZsW77a18beWw&s=10',
        ],
        [
            'title' => 'The Dark Knight',
            'director' => 'Christopher Nolan',
            'year' => 2008,
            'genre' => 'Action',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRxsc3y8f6axKrxHKlFnRaVaByZd9GxgIxdvmurQxJtrby1y05lW1SG0mOnNpwTq90m_pAIjw&s=10',
        ],
    ];
@endphp
    <div class="card overflow-hidden">
        <div class="card-body pt-3">
            <p>
                Welcome! This is your user movies page. You can put any content here that you want to show to the user after they log in. You can also use this page to show the user's profile information, or any other information that you want to show to the user after they log in.
            </p>

            <div class="row g-4">
                @foreach($movies as $movie)
                    <div class="col-md-3">
                        <div class="card h-100">
                            <img src="{{ $movie['image'] }}" class="card-img-top" alt="{{ $movie['title'] }} poster">
                            <div class="card-body">
                                <h5 class="card-title">{{ $movie['title'] }}</h5>

                                <p class="card-text">
                                    <strong>Director:</strong>
                                    {{ $movie['director'] }}
                                    <br>
                                    <strong>Year:</strong>
                                    {{ $movie['year'] }}
                                    <br>
                                    <strong>Genre:</strong>
                                    {{ $movie['genre'] }}
                                </p>
                                <a href="#" class="btn btn-primary">View Movie</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
