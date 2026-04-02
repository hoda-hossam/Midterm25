<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            $request->user()->hasRole('Member') && $request->user()->can('borrow books'),
            403
        );

        $validated = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
        ]);

        $borrowed = DB::transaction(function () use ($request, $validated) {
            $book = Book::query()->lockForUpdate()->findOrFail($validated['book_id']);

            if ($book->copies <= 0) {
                return false;
            }

            Borrowing::create([
                'user_id' => $request->user()->id,
                'book_id' => $book->id,
                'borrowed_at' => now(),
            ]);

            $book->decrement('copies');

            return true;
        });

        if (! $borrowed) {
            return back()->with('error', 'Book Currently Unavailable');
        }

        return redirect()->route('profile.index')->with('success', 'Book borrowed successfully.');
    }
}
