<?php

use App\Http\Controllers\Api\TicketController;
use App\Models\Donation;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

/**
 * API Routes
 * 
 * Public API endpoints for ticket creation and data retrieval.
 * 
 * @package Routes
 */

// Get list of projects for ticket form
Route::get('/projects', function () {
    return response()->json(Project::all());
})->name('api.projects');

// Get list of donations for ticket form
Route::get('/donations', function () {
    return response()->json(Donation::all());
})->name('api.donations');

// Create a new ticket (public endpoint)
Route::post('/tickets', [TicketController::class, 'store'])->name('api.tickets.store');

