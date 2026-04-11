<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// PTM 3
Route::get("/", [HomeController::class, "index"]);
Route::get("/profile", [HomeController::class, "profile"]);
// END PTM 3

// PTM 4
Route::get("/projects", function () {
    return view("pages.projects");
});

Route::get("/about", function () {
    return view("pages.about");
});

Route::get("/contact", function () {
    return view("pages.contact");
});
// END PTM 4
