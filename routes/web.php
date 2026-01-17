
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\MenuController;

Route::get('/', [OrderController::class,'index']);
Route::post('/order', [OrderController::class,'store'])->middleware('auth');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('menus', MenuController::class);
});
