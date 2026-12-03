<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\BranchController;

Route::get('/home', function () {
    return view('home');
});

Route::resource('vacancies', VacancyController::class);
Route::resource('companies', CompanyController::class)->only(['index', 'show']);
Route::resource('branches', BranchController::class)->only(['index', 'show']);