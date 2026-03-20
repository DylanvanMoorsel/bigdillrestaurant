<?php

use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //dd('Welkom bij de restaurant app!');
return redirect('/restaurants');
});

Route::resource('restaurants', RestaurantController::class);