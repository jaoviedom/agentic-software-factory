<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/prototypes/qr-attendance');

Route::view('/prototypes/qr-attendance', 'prototypes.qr-attendance')
    ->name('prototypes.qr-attendance');

Route::view('/prototypes/ui-kit', 'prototypes.ui-kit')
    ->name('prototypes.ui-kit');
