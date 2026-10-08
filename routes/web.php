<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//terms and privacy
Route::get('/terms-condition', 'CmsController@termCondition');
Route::get('/privacy-policy', 'CmsController@privacyPolicy');
Route::get('/about-us', 'CmsController@about');


Auth::routes();

Route::get('/login', function () {
    return redirect()->route('admin.login');
});
Route::get('/register', function () {
    return redirect()->route('admin.login');
});

Route::get('/home', 'HomeController@index')->name('home');
