@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Library Catalogue</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Copies</th>
                            <th>Status</th>
                            @if (auth()->user()->hasRole('Member'))
                                <th>Borrow</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->isbn }}</td>
                                <td>{{ $book->copies }}</td>
                                <td>
                                    @if ($book->copies > 0)
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Book Currently Unavailable</span>
                                    @endif
                                </td>
                                @if (auth()->user()->hasRole('Member'))
                                    <td>
                                        <form action="{{ route('borrowings.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                                            <button type="submit" class="btn btn-sm btn-primary">Borrow</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasRole('Member') ? 6 : 5 }}" class="text-center">No books found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
