<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfilesController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\GenreController;

Route::get('/', fn () => view('landingpage'))->name('landing_page');

Route::get('/home', [GameController::class, 'homeIndex'])->name('home');
Route::get('/home/guest', [GameController::class, 'homeIndex'])->name('home_guest');
Route::get('/home/customer', [GameController::class, 'homeIndex'])->middleware(['auth', 'role.customer'])->name('home_customer');
Route::get('/home/admin', [GameController::class, 'homeIndex'])->middleware(['auth', 'role.admin'])->name('home_admin');

Route::get('/detail/guest/{id}', [GameController::class, 'detail'])->name('detail_guest');
Route::get('/detail/customer/{id}', [GameController::class, 'detail'])->middleware(['auth', 'role.customer'])->name('detail_customer');
Route::get('/detail/admin/{id}', [GameController::class, 'detail'])->middleware(['auth', 'role.admin'])->name('detail_admin');

Route::match(['GET','POST'], '/search', [GameController::class, 'searchGame'])->name('search_guest');
Route::match(['GET','POST'], '/search/customer', [GameController::class, 'searchGame'])->middleware(['auth', 'role.customer'])->name('search_customer');
Route::match(['GET','POST'], '/search/admin', [GameController::class, 'searchGame'])->middleware(['auth', 'role.admin'])->name('search_admin');

Route::get('/login', [AuthenticationController::class, 'showLogin'])->name('login_page');
Route::post('/login', [AuthenticationController::class, 'login'])->name('login');
Route::get('/register', [AuthenticationController::class, 'showRegister'])->name('register_page');
Route::post('/register', [AuthenticationController::class, 'register_logic'])->name('register');
Route::post('/logout', [AuthenticationController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/cart', [TransactionsController::class, 'cart_view'])->middleware(['auth', 'role.customer'])->name('cart_view');
Route::post('/cart', [TransactionsController::class, 'add_to_cart'])->middleware(['auth', 'role.customer'])->name('add_to_cart');
Route::delete('/cart/{id}', [TransactionsController::class, 'delete_game_in_cart'])->middleware(['auth', 'role.customer'])->name('delete_game_in_cart');
Route::post('/purchase', [TransactionsController::class, 'purchase'])->middleware(['auth', 'role.customer'])->name('purchase');
Route::get('/history', [TransactionsController::class, 'history_index'])->middleware(['auth', 'role.customer'])->name('history_index');

Route::get('/profile/admin/{id}', [ProfilesController::class, 'myProfile'])->middleware(['auth', 'role.admin'])->name('profile_admin');
Route::get('/profile/customer/{id}', [ProfilesController::class, 'myProfile'])->middleware(['auth', 'role.customer'])->name('profile_customer');
Route::patch('/profile/{id}', [ProfilesController::class, 'updateProfileLogic'])->middleware('auth')->name('profile_update');

Route::get('/managegame', [AdminsController::class, 'game_index'])->middleware(['auth', 'role.admin'])->name('manage_game');
Route::get('/managegame/add', [AdminsController::class, 'createGame'])->middleware(['auth', 'role.admin'])->name('manage_game_add_game_view');
Route::post('/managegame', [AdminsController::class, 'addGameLogic'])->middleware(['auth', 'role.admin'])->name('manage_game_add_game_logic');
Route::get('/managegame/{id}/edit', [AdminsController::class, 'updateGameView'])->middleware(['auth', 'role.admin'])->name('manage_game_update_view');
Route::patch('/managegame/{id}', [AdminsController::class, 'updateGameLogic'])->middleware(['auth', 'role.admin'])->name('manage_game_update_logic');
Route::delete('/managegame/{id}', [AdminsController::class, 'deleteGame'])->middleware(['auth', 'role.admin'])->name('manage_game_delete');
Route::get('/managegame/search', [AdminsController::class, 'searchManageGames'])->middleware(['auth', 'role.admin'])->name('search_manage_game');

Route::get('/managegenre', [AdminsController::class, 'genre_index'])->middleware(['auth', 'role.admin'])->name('manage_genre');
Route::get('/managegenre/{id}', [GenreController::class, 'genre_detail'])->middleware(['auth', 'role.admin'])->name('manage_genre_detail');
Route::patch('/managegenre/{id}', [AdminsController::class, 'updateGenreName'])->middleware(['auth', 'role.admin'])->name('manage_genre_update_name');

Route::get('/page/{slug}', function ($slug) {
    $page = \App\Models\FooterPage::query()
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return view('store.page', compact('page'));
})->name('footer_page');
