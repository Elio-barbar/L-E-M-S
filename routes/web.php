<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Database Dashboard - Direct access to visualizer
Route::get('/dashboard', function () {
    return redirect('/dashboard.html');
});

// API routes are loaded via bootstrap/app.php
// Do not manually require api.php here to avoid duplicate route names

