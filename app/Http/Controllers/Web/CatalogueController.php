<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('view catalogue'), 403);

        $books = Book::orderBy('title')->get();

        return view('catalogue.index', compact('books'));
    }
}
