<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Load API routes (bootstrap configuration currently loads only web.php)
if (file_exists(base_path('routes/api.php'))) {
    require base_path('routes/api.php');
}
