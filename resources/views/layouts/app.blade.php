<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Online Library</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @auth
                        @can('view catalogue')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('catalogue.index') }}">Catalogue</a>
                            </li>
                        @endcan

                        @if (auth()->user()->hasRole('Member'))
                            @can('view member profile')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('profile.index') }}">My Profile</a>
                                </li>
                            @endcan
                        @endif

                        @can('view members')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('members.index') }}">Members</a>
                            </li>
                        @endcan

                        @can('manage books')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('books.index') }}">Manage Books</a>
                            </li>
                        @endcan

                        @can('create librarian accounts')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.librarians.create') }}">Create Librarian</a>
                            </li>
                        @endcan

                        @can('view roles and permissions')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.roles.index') }}">Roles & Permissions</a>
                            </li>
                        @endcan
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
