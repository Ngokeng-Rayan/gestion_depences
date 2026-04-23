<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['message' => 'ExpenseTracker API - use /api routes'];
});
