<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;

// PTM 3
Route::get("/", [HomeController::class, "index"]);
Route::get("/profile", [HomeController::class, "profile"]);
// END PTM 3

// PTM 4
Route::group(["prefix" => "project"], function() {
    Route::get("/", [ProjectController::class, 'index'])->name('project.all');
    Route::get("/{id}", [ProjectController::class, 'show'])->name('project.show');
});

Route::get("/about", function () {
    return view("pages.about");
});

Route::get("/contact", function () {
    return view("pages.contact");
});
// END PTM 4
