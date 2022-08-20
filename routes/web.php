<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\Voyagers\VoyagerController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;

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

Route::get('/', [PagesController::class, 'index'])->name('welcome');
Route::get('/about-us', [PagesController::class, 'aboutUs'])->name('about');
Route::get('/contact-us', [PagesController::class, 'contactUs'])->name('contact');
Route::get('/events', [PagesController::class, 'event'])->name('event');
Route::get('/event-details/{slug}', [PagesController::class, 'eventDetails'])->name('event-details');
Route::get('/sermon', [PagesController::class, 'sermon'])->name('sermon');
Route::get('/sermon-details/{slug}', [PagesController::class, 'sermon-details']);
Route::get('/blog', [PagesController::class, 'blog'])->name('blog');
Route::get('/blog-details/{slug}', [PagesController::class, 'blogDetails'])->name('blog-details');
Route::get('history')->name('history');
Route::get('contact-us', [PagesController::class, 'contactUs'])->name('contact-us');
Route::post('contact', [PagesController::class, 'contact'])->name('contact');
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
    // Route::post('upload', [VoyagerController::class, 'upload'])->name('voyager.upload');

});
