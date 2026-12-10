<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/prestamos', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/prestamos', [LoanController::class, 'store'])
        ->middleware('can:loans.create')
        ->name('loans.store');
    Route::post('/prestamos/{loan}/aprobar', [LoanController::class, 'approve'])
        ->middleware('can:loans.approve')
        ->name('loans.approve');
    Route::post('/prestamos/{loan}/devolver', [LoanController::class, 'returnBook'])
        ->middleware('can:loans.return')
        ->name('loans.return');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::resource('libros', BookController::class)
            ->parameters(['libros' => 'book'])
            ->names('books')
            ->middleware('can:books.manage')
            ->except('show');

        Route::resource('categorias', CategoryController::class)
            ->parameters(['categorias' => 'category'])
            ->names('categories')
            ->middleware('can:categories.manage')
            ->except('show');

        Route::resource('usuarios', UserController::class)
            ->parameters(['usuarios' => 'user'])
            ->names('users')
            ->middleware('can:users.manage')
            ->except('show');

        Route::resource('roles', RoleController::class)
            ->names('roles')
            ->middleware('can:roles.manage')
            ->except('show');

        Route::get('/reportes/prestamos', [LoanReportController::class, 'index'])
            ->middleware('can:reports.view')
            ->name('reports.loans');
    });
});
