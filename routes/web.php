<?php

use Illuminate\Support\Facades\Route;

// routes/web.php
Route::get('/', function () {
    return view('welcome'); // no need for .php
})->name('welcome');

// routes/web.php
Route::get('/admin/dashboard', function () {
    return view('admin.admindashboard'); // no need for .php
})->name('admin.dashboard');

// routes/web.php
Route::get('/admin/Company', function () {
    return view('admin.company'); // no need for .php
})->name('admin.company');

// routes/web.php
Route::get('/admin/Trucker', function () {
    return view('admin.trucker'); // no need for .php
})->name('admin.trucker');

// routes/web.php
Route::get('/admin/Availabletrip', function () {
    return view('admin.availabletrips'); // no need for .php
})->name('admin.availabletrips');

// routes/web.php
Route::get('/admin/Pendingtrip', function () {
    return view('admin.pendingtrip'); // no need for .php
})->name('admin.pendingtrip');

// routes/web.php
Route::get('/admin/Completedtrip', function () {
    return view('admin.completedtrip'); // no need for .php
})->name('admin.completedtrip');

// routes/web.php
Route::get('/admin/Cancelledtrip', function () {
    return view('admin.cancelledtrip'); // no need for .php
})->name('admin.cancelledtrip');

