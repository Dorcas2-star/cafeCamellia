<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CandidatesResultController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthController::class,'loginpage'])->name('login');
Route::get('/register',[AuthController::class,'registerpage'])->name('register');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard')->middleware('auth');
Route::post('register',[AuthController::class,'register'])->name('registeruser');
Route::post('login',[AuthController::class,'login'])->name('loginuser')->middleware('throttle:5,1');
Route::post('logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('posts',[PostsController::class,'index'])->name('posts');
    Route::post('newpost',[PostsController::class,'create'])->name('newpost');
    Route::delete('deletepost',[PostsController::class,'delete'])->name('deletepost');
    Route::put('updatepost',[PostsController::class,'update'])->name('updatepost');

    Route::get('candidates',[CandidatesResultController::class,'index'])->name('candidates');
    Route::post('newcandidates',[CandidatesResultController::class,'create'])->name('newcandidateadded');
    Route::put('updatecandidate',[CandidatesResultController::class,'update'])->name('updatecandidate');
    Route::delete('deletecandidate',[CandidatesResultController::class,'delete'])->name('deletecandidate');

    Route::get('/report',[ReportController::class,'index'])->name('report');
});