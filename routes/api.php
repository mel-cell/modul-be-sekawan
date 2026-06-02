<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

Route::prefix("v1")->group(function () {
    // auth
    Route::post("register", [AuthController::class, "register"]);
    Route::post("login", [AuthController::class, "login"])->name("login");

    Route::middleware("auth:api")->group(function () {
        // auth logout
        Route::post("logout", [AuthController::class, "logout"]);

        Route::apiResource("products", ProductController::class);
        Route::apiResource("product-categories", CategoryController::class);
    });
});
