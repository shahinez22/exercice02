<?php

use App\Http\Controllers\StudentController; 
 
Route::get('/', [StudentController::class, 'index']); 
Route::post('/students', [StudentController::class, 'store']); 
