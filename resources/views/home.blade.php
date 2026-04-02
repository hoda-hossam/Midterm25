@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Online Library Management System</h1>
                    <p class="mb-4">
                        This system provides secure registration, login, role-based access, book management,
                        and controlled borrowing for the library catalogue.
                    </p>

                    @auth
                        <div class="d-flex flex-wrap gap-2">
                            @can('view catalogue')
                                <a href="{{ route('catalogue.index') }}" class="btn btn-primary">View Catalogue</a>
                            @endcan

                            @if (auth()->user()->hasRole('Member'))
                                @can('view member profile')
                                    <a href="{{ route('profile.index') }}" class="btn btn-outline-primary">My Profile</a>
                                @endcan
                            @endif

                            @can('manage books')
                                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Manage Books</a>
                            @endcan
                        </div>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
