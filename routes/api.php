<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\RegisteredCompanyController;

// Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Company Registration via Map
Route::post('/register-company', [RegisteredCompanyController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->namespace('App\Http\Controllers\Admin')->group(function () {
        Route::get('/dashboard', 'DashboardController@index');

        // Officers
        Route::get('/officers', 'ForestOfficerController@index');
        Route::post('/officers', 'ForestOfficerController@store');
        Route::put('/officers/{id}', 'ForestOfficerController@update');
        Route::delete('/officers/{id}', 'ForestOfficerController@destroy');

        // Companies
        Route::get('/companies', 'CompanyController@index');
        Route::post('/companies', 'CompanyController@store');
        Route::get('/companies/{id}', 'CompanyController@show');
        Route::put('/companies/{id}', 'CompanyController@update');
        Route::delete('/companies/{id}', 'CompanyController@destroy');
        Route::post('/companies/{id}/approve', 'CompanyController@approve');
        Route::post('/companies/{id}/assign-officer', 'CompanyController@assignOfficer');
        Route::get('/companies/{id}/permit', 'CompanyController@downloadPermit');

        // Forest Areas
        Route::get('/forest-areas', 'ForestAreaController@index');
        Route::post('/forest-areas', 'ForestAreaController@store');
        Route::put('/forest-areas/{id}', 'ForestAreaController@update');
        Route::delete('/forest-areas/{id}', 'ForestAreaController@destroy');

        // Cutting Requests Oversight
        Route::get('/cutting-requests', 'CuttingRequestController@index');
        Route::post('/cutting-requests', 'CuttingRequestController@store');
        Route::put('/cutting-requests/{id}', 'CuttingRequestController@update');
        Route::delete('/cutting-requests/{id}', 'CuttingRequestController@destroy');
        Route::post('/cutting-requests/{id}/accept', 'CuttingRequestController@accept');
        Route::post('/cutting-requests/{id}/reject', 'CuttingRequestController@reject');
    });

    // Officer Routes
    Route::middleware('role:forest_officer')->prefix('officer')->namespace('App\Http\Controllers\Officer')->group(function () {
        Route::get('/dashboard', 'DashboardController@index');

        // Companies
        Route::get('/companies', 'CompanyController@index');
        Route::post('/companies', 'CompanyController@store');
        Route::get('/companies/{id}', 'CompanyController@show');
        Route::put('/companies/{id}', 'CompanyController@update');
        Route::delete('/companies/{id}', 'CompanyController@destroy');

        // Cutting Requests
        Route::get('/cutting-requests', 'CuttingRequestController@index');
        Route::get('/cutting-requests/{id}', 'CuttingRequestController@show');
        Route::post('/cutting-requests/{id}/accept', 'CuttingRequestController@accept');
        Route::post('/cutting-requests/{id}/reject', 'CuttingRequestController@reject');
        Route::delete('/cutting-requests/{id}', 'CuttingRequestController@destroy');
        Route::post('/cutting-requests/{id}/report', 'CuttingRequestController@cuttingDoneReport');

        // Timber Sales
        Route::get('/timber-sales', 'TimberSaleController@index');
        Route::delete('/timber-sales/{id}', 'TimberSaleController@destroy');
        Route::get('/timber-sales/{id}/report', 'TimberSaleController@generateReport');

        // Replantations
        Route::apiResource('replantations', 'ReplantationController');

        // Violations
        Route::apiResource('violations', 'ViolationController');
    });

    // Company Routes
    Route::middleware('role:company')->prefix('company')->namespace('App\Http\Controllers\Company')->group(function () {
        Route::get('/dashboard', 'DashboardController@index');

        // Timber Sales
        Route::apiResource('timber-sales', 'TimberSaleController');
        Route::get('/timber-sales/{id}/report', 'TimberSaleController@generateReport');

        // Cutting Requests
        Route::apiResource('cutting-requests', 'CuttingRequestController');

        // Permit
        Route::get('/permit', 'PermitController@index');
    });
});