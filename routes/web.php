<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// PTM 3
Route::get("/", [HomeController::class, "index"])->name('home');
Route::get("/profile", [HomeController::class, "profile"])->name('profile');
// END PTM 3

// PTM 4
Route::group([
    "prefix" => "project",
    "as" => "project.",
], function() {
    Route::get("/", [ProjectController::class, 'index'])->name('index');
    Route::get("/{id}", [ProjectController::class, 'show'])->name('show');
});

Route::get("/about", function () {
        // return view("pages.about");
});

Route::get("/contact", function () {
    // return view("pages.contact");
});
// END PTM 4

// PTM 8
Route::group([
    "prefix" => "admin",
    "as" => "admin.",
    "middleware" => "admin",
], function() {
    Route::get("/", [AdminController::class, 'index'])->name('dashboard');
    Route::resource("project", AdminProjectController::class);

    // START PTM 10
    Route::get("/project/exports/pdf", [AdminProjectController::class, 'exportsPDF'])->name('project.exports.pdf');
    // END PTM 10

    // START PTM 12
    Route::resource("/user", AdminUserController::class);
    // END PTM 12
});
// END PTM 8

// START PTM 9
Route::group([
    "prefix" => "auth",
    "as" => "admin.auth",
], function() {
    Route::get("/", [AdminAuthController::class, 'login']);
    Route::post('/', [AdminAuthController::class, 'auth'])->name('.auth');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('.logout');
});
// END PTM 9
