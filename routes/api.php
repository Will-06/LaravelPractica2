<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GraduateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AcademicTitleController;
use App\Http\Controllers\KnowledgeAreaController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;

Route::apiResource('graduates', GraduateController::class);
Route::apiResource('companies', CompanyController::class);
Route::apiResource('academic-titles', AcademicTitleController::class);
Route::apiResource('knowledge-areas', KnowledgeAreaController::class);
Route::apiResource('countries', CountryController::class);
Route::apiResource('states', StateController::class);
Route::apiResource('cities', CityController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
