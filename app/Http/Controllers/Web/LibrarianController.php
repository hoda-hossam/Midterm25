<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LibrarianController extends Controller
{
    public function create(Request $request): View
    {
        abort_unless($request->user()->can('create librarian accounts'), 403);

        return view('admin.librarians.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('create librarian accounts'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $librarian = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $librarian->assignRole('Librarian');

        return redirect()
            ->route('admin.librarians.create')
            ->with('success', 'Librarian account created successfully.');
    }
}
