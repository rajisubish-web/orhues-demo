<?php

use App\Http\Controllers\ClassBookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use Illuminate\Support\Facades\Route;

Route::get('/',               [HomeController::class, 'index'])->name('home');
Route::get('/heritage',       [HomeController::class, 'heritage'])->name('heritage');
Route::get('/shop',           [HomeController::class, 'shop'])->name('shop');
Route::get('/shop/{product:slug}', [HomeController::class, 'product'])->name('shop.show');
Route::get('/gallery',        [HomeController::class, 'gallery'])->name('gallery');
Route::get('/testimonials',   [HomeController::class, 'testimonials'])->name('testimonials');
Route::get('/team',           [HomeController::class, 'team'])->name('team');
// The FAQ page was retired; its questions now live on the home and Class pages.
Route::redirect('/faq', '/#faq', 301);
Route::get('/blog',           [HomeController::class, 'blog'])->name('blog');
Route::get('/blog/{post:slug}',[HomeController::class, 'blogPost'])->name('blog.show');
Route::get('/benefits',       [HomeController::class, 'benefits'])->name('benefits');
Route::get('/benefits/{slug}',[HomeController::class, 'benefit'])->name('benefit.show');
Route::get('/contact',        [ContactController::class, 'index'])->name('contact');
Route::post('/contact',       [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/services',                [HomeController::class, 'services'])->name('services');
// The Class page is now "Training". Its controller method and CMS slug keep the old
// name (neither is visible to a visitor); both old URLs 301 to the new one.
Route::get('/services/training',       [HomeController::class, 'masterclass'])->name('training');
Route::get('/services/infrastructure', [HomeController::class, 'infrastructure'])->name('infrastructure');
Route::permanentRedirect('/services/class', '/services/training');
Route::permanentRedirect('/masterclass',    '/services/training');
Route::get('/technology',     [HomeController::class, 'technology'])->name('technology');
Route::get('/press-releases', [HomeController::class, 'press'])->name('press');
// Articles became Press Release; old links (and indexed article pages) land on the new page.
Route::permanentRedirect('/articles', '/press-releases');
Route::permanentRedirect('/articles/{any}', '/press-releases')->where('any', '.*');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms',          [HomeController::class, 'terms'])->name('terms');
Route::get('/shipping',       [HomeController::class, 'shipping'])->name('shipping');

Route::post('/class-booking',  [ClassBookingController::class, 'store'])->middleware('throttle:5,1')->name('class-booking.store');
Route::post('/class-callback', [ClassBookingController::class, 'callback'])->middleware('throttle:5,1')->name('class-callback.store');
Route::post('/ceo-call',       [ClassBookingController::class, 'ceoCall'])->middleware('throttle:5,1')->name('ceo-call.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.subscribe');
