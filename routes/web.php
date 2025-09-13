<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Frontend\HomeController as FrontendController;
Route::name('frontend.')->group(function () {
    Route::get('/',[FrontendController::class,'homepage'])->name('home');
    Route::get('/about',[FrontendController::class,'about'])->name('about');
    Route::get('/shop/{slug?}',[FrontendController::class,'shop'])->name('shop');
    Route::get('/product/{slug}',[FrontendController::class,'singleProduct'])->name('product.view');
    Route::get('/search',[FrontendController::class,'searchProducts'])->name('product.search');
});
Route::get('sign-up',[CustomerController::class,'signUp'])->name('customer.register');
Route::post('sign-up',[CustomerController::class,'register'])->name('customer.register.confirm');
Route::get('sign-in',[CustomerController::class,'signIn'])->name('customer.login');



Auth::routes();