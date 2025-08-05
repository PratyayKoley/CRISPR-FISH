<?php

use App\Http\Controllers\AddGuideSeqController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/add-guide-seq', [AddGuideSeqController::class, 'proxy']);
