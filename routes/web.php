<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BookController;
use App\Http\Controllers\Web\BorrowingController;
use App\Http\Controllers\Web\CatalogueController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\LibrarianController;
use App\Http\Controllers\Web\MemberController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\RolePermissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/catalogue', [CatalogueController::class, 'index'])
        ->middleware('can:view catalogue')
        ->name('catalogue.index');

    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->middleware('can:borrow books')
        ->name('borrowings.store');

    Route::get('/profile', [ProfileController::class, 'index'])
        ->middleware('can:view member profile')
        ->name('profile.index');

    Route::get('/members', [MemberController::class, 'index'])
        ->middleware('can:view members')
        ->name('members.index');

    Route::get('/books', [BookController::class, 'index'])
        ->middleware('can:manage books')
        ->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])
        ->middleware('can:manage books')
        ->name('books.create');
    Route::post('/books', [BookController::class, 'store'])
        ->middleware('can:manage books')
        ->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])
        ->middleware('can:manage books')
        ->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])
        ->middleware('can:manage books')
        ->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->middleware('can:manage books')
        ->name('books.destroy');

    Route::get('/admin/librarians/create', [LibrarianController::class, 'create'])
        ->middleware('can:create librarian accounts')
        ->name('admin.librarians.create');
    Route::post('/admin/librarians', [LibrarianController::class, 'store'])
        ->middleware('can:create librarian accounts')
        ->name('admin.librarians.store');

    Route::get('/admin/roles-permissions', [RolePermissionController::class, 'index'])
        ->middleware('can:view roles and permissions')
        ->name('admin.roles.index');
});
