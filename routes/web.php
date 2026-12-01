<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenteriController;

Route::get('/', function () {
    return redirect()->route('menteri.index');
});

Route::resource('menteri', MenteriController::class)->except('show');