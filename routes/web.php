<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// ------------------------------------------------------------------------



// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Components Group
Route::prefix('components')->group(function () {
    Route::get('/buttons', function () {
        return view('buttons');
    })->name('components.buttons');

    Route::get('/cards', function () {
        return view('cards');
    })->name('components.cards');
});

// Utilities Group
Route::prefix('utilities')->group(function () {
    Route::get('/color', function () {
        return view('utilities-color');
    })->name('utilities.color');

    Route::get('/border', function () {
        return view('utilities-border');
    })->name('utilities.border');

    Route::get('/animation', function () {
        return view('utilities-animation');
    })->name('utilities.animation');

    Route::get('/other', function () {
        return view('utilities-other');
    })->name('utilities.other');
});

// Pages Group
Route::prefix('pages')->group(function () {
    Route::get('/404', function () {
        return view('404');
    })->name('pages.404');

    Route::get('/blank', function () {
        return view('blank');
    })->name('pages.blank');
});

// Charts
Route::get('/charts', function () {
    return view('charts');
})->name('charts');

// Tables
Route::get('/tables', function () {
    return view('tables');
})->name('tables');
// ------------------------------------------------------------------------


/*
// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Components Group
Route::prefix('components')->group(function () {
    Route::get('/buttons', function () {
        return view('buttons');
    })->name('components.buttons');

    Route::get('/cards', function () {
        return view('cards');
    })->name('components.cards');
});

// Utilities Group
Route::prefix('utilities')->group(function () {
    Route::get('/color', function () {
        return view('utilities-color');
    })->name('utilities.color');

    Route::get('/border', function () {
        return view('utilities-border');
    })->name('utilities.border');

    Route::get('/animation', function () {
        return view('utilities-animation');
    })->name('utilities.animation');

    Route::get('/other', function () {
        return view('utilities-other');
    })->name('utilities.other');
});

// Pages Group
Route::prefix('pages')->group(function () {
    Route::get('/404', function () {
        return view('404');
    })->name('pages.404');

    Route::get('/blank', function () {
        return view('blank');
    })->name('pages.blank');
});

// Charts
Route::get('/charts', function () {
    return view('charts');
})->name('charts');

// Tables
Route::get('/tables', function () {
    return view('tables');
})->name('tables');
*/
// ------------------------------------------------------------------------