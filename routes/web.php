<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/athletes', function () {
    return DB::table('athletes')->get();
});
