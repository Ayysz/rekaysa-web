<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;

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
        // return view("pages.about");
});

Route::get("/contact", function () {
    // return view("pages.contact");
});
// END PTM 4

// PTM 8
Route::group([
    "prefix" => "admin",
    "as" => "admin."
], function() {
    Route::get("/", [AdminController::class, 'index'])->name('index');

    Route::resource("project", AdminProjectController::class);
    // Route::group([
    //         "prefix" => "project",
    //         "as" => "project."
    //     ],
    //     function() {
    // });
});
// END PTM 8
