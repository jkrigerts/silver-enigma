<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/items');

Route::get('items/print', [ItemController::class, 'print'])->name('items.print');

Route::resource('items', ItemController::class);
