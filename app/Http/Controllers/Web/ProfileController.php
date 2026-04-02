<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->hasRole('Member') && $request->user()->can('view member profile'),
            403
        );

        $borrowings = $request->user()
            ->borrowings()
            ->with('book')
            ->latest('borrowed_at')
            ->get();

        $currentBorrowingCount = $borrowings->count();

        return view('profile.index', compact('borrowings', 'currentBorrowingCount'));
    }
}
