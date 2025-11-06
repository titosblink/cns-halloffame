<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $v= "1";
     $nav = array('v'=>$v);
    return view('welcome',$nav);
});

Route::get('/biodata', function () {
    $v= "2";
     $nav = array('v'=>$v);
    return view('biodata',$nav);
});

Route::get('/education', function(){
    $v= "3";
     $nav = array('v'=>$v);
    return view('education',$nav);
});

Route::get('/personnal', function(){
    $v= "4";
     $nav = array('v'=>$v);
    return view('personnal',$nav);
});

Route::get('/professional', function(){
    $v= "5";
     $nav = array('v'=>$v);
    return view('professional',$nav);
});

Route::get('/gallery',function(){
    $v= "7";
     $nav = array('v'=>$v);
    return view('gallery',$nav);
});

Route::get('/honours',function(){
    $v= "6";
     $nav = array('v'=>$v);
    return view('honours',$nav);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
