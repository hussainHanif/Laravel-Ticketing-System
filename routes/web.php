<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public ticket creation form
Route::get('/tickets/create', function () {
    return view('ticket-form');
})->name('tickets.create');

