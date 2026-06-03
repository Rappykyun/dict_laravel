@extends('layout')
@section('title', 'User Dashboard')

<?php session()->put('operationname', 'dashboard'); ?>
@section('content')
    <div class="card overflow-hidden">
        <div class="card-body pt-3">
            <div class="row g-4">
                <div class="col-12 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Movies</h5>

                            <h6 class="card-subtitle mb-2 text-body-secondary">Movies</h6>

                            <h3 class="card-text text-red-500 text-2xl font-bold">3</h3>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Total Books</h5>

                            <h6 class="card-subtitle mb-2 text-body-secondary">Books</h6>

                            <h3 class="card-text text-red-500 text-2xl font-bold">{{ $data }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="p-4">
            Welcome! This is your user dashboard. You can put any content here that you want to show to the user after they log in. You can also use this page to show the user's profile information, or any other information that you want to show to the user after they log in.
        </p>
    </div>
</div></div>
@endsection
