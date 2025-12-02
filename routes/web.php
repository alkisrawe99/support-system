<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
require __DIR__.'/admin.php';
Route::get('/', [TicketController::class, 'create']);
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
