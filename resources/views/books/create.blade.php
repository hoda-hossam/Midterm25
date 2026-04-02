@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header">Add Book</div>
                <div class="card-body">
                    <form action="{{ route('books.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Author</label>
                            <input type="text" name="author" id="author" class="form-control" value="{{ old('author') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" name="isbn" id="isbn" class="form-control" value="{{ old('isbn') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="copies" class="form-label">Copies</label>
                            <input type="number" name="copies" id="copies" class="form-control" value="{{ old('copies') }}" min="0" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Book</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
