<?php

use Illuminate\Support\Facades\Route;
use DbStudio\Http\Controllers\DBStudioController;

Route::group([
    'prefix' => 'db-studio',
    'middleware' => config('db-studio.middleware'),
], function () {
    // Main UI
    Route::get('/', [DBStudioController::class, 'index'])->name('db-studio.index');

    // API Routes
    Route::prefix('api')->group(function () {
        // Tables
        Route::get('/tables', [DBStudioController::class, 'getTables'])->name('db-studio.api.tables');
        Route::get('/tables/{table}/structure', [DBStudioController::class, 'getTableStructure'])->name('db-studio.api.table.structure');
        Route::get('/tables/{table}/data', [DBStudioController::class, 'getTableData'])->name('db-studio.api.table.data');

        // CRUD Operations
        Route::get('/tables/{table}/rows/{id}', [DBStudioController::class, 'getRow'])->name('db-studio.api.row.get');
        Route::post('/tables/{table}/rows', [DBStudioController::class, 'createRow'])->name('db-studio.api.row.create');
        Route::put('/tables/{table}/rows/{id}', [DBStudioController::class, 'updateRow'])->name('db-studio.api.row.update');
        Route::delete('/tables/{table}/rows/{id}', [DBStudioController::class, 'deleteRow'])->name('db-studio.api.row.delete');

        // SQL Query
        Route::post('/query', [DBStudioController::class, 'executeQuery'])->name('db-studio.api.query');
    });
});