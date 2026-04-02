<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('manage books'), 403);

        $books = Book::orderBy('title')->get();

        return view('books.index', compact('books'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->can('manage books'), 403);

        return view('books.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('manage books'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', 'unique:books,isbn'],
            'copies' => ['required', 'integer', 'min:0'],
        ]);

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    public function edit(Request $request, Book $book): View
    {
        abort_unless($request->user()->can('manage books'), 403);

        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        abort_unless($request->user()->can('manage books'), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', Rule::unique('books', 'isbn')->ignore($book->id)],
            'copies' => ['required', 'integer', 'min:0'],
        ]);

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Request $request, Book $book): RedirectResponse
    {
        abort_unless($request->user()->can('manage books'), 403);

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}
