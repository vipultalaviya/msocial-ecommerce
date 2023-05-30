<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/

Route::group(['namespace' => 'Api\V1','prefix' => 'v1'], function () {
    Route::post('app-version', 'CommonController@appVersion');
    Route::get('banners', 'CommonController@banners');
    Route::get('categories', 'CommonController@categories');
    Route::post('products', 'CommonController@products');
    Route::post('product', 'CommonController@product');

    Route::post('login', 'LoginController@login');
    Route::post('register', 'LoginController@register');
    Route::post('otp-check', 'LoginController@checkOtp');
    Route::group(['middleware' => 'userAuth'], function() {
		Route::get('logout', 'UserController@logout');
		Route::get('profile', 'UserController@index');
		Route::post('profile-update', 'UserController@profileUpdate');

        Route::get('addresses', 'UserController@addresses');
        Route::post('address/create', 'UserController@addressCreate');
        Route::post('address/view', 'UserController@address');
        Route::post('address/update', 'UserController@addressUpdate');
        Route::post('address/delete', 'UserController@deleteAddress');
        Route::post('address/default', 'UserController@selectDefaultAddress');

        Route::get('carts', 'CartController@carts');
        Route::get('cart-count', 'CartController@cartCount');
        Route::post('cartAddOrUpdate', 'CartController@cartAddOrUpdate');
        Route::post('cart-delete', 'CartController@delete');

        Route::post('promotion-apply', 'OrderController@promotionApply');
        Route::get('order-checkout', 'OrderController@orderCheckout');
        Route::post('order-place', 'OrderController@orderPlace');
        Route::get('orders', 'OrderController@orders');
        Route::post('order-detail', 'OrderController@orderDetail');

	});

});