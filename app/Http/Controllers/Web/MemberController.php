<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('view members'), 403);

        $members = User::role('Member')->latest()->get();

        return view('members.index', compact('members'));
    }
}
