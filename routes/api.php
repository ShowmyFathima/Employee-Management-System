<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\DesignationController;

Route::post('/login', [AuthController::class, 'login']);

// Route::get('/designations', [DesignationController::class, 'index']);
Route::apiResource('designations', DesignationController::class)->names('api.designation');


Route::middleware('auth:sanctum')->group(
    function () {

        Route::post('/departments', [DepartmentController::class, 'store']);

        Route::get('/departments', [DepartmentController::class, 'index']);

        Route::put('/departments/{department}', [DepartmentController::class, 'update']);

        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy']);



        Route::get(
            '/user',
            function (Request $request) {
                return $request->user();
            }
        );
    }

);
