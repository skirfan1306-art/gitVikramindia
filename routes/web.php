<?php
require __DIR__.'/admin.php';
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Auth\UserAuth;




Route::get('/', function(){
    return view('welcome');
});

