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

Route::group(['namespace' => 'Admin', 'prefix' => 'control-panel', 'as' => 'admin.' ], function () {
    Route::get('/', 'LoginController@index')->name('loginForm');
    Route::get('login', 'LoginController@index');
    Route::post('login', 'LoginController@login')->name('login');
	Route::get('logout','LoginController@logout')->name('logout');

    Route::group(['middleware' => 'adminAuth'], function () {
	    Route::get('dashboard','DashboardController@index')->name('dashboard');

	    // Category Controller
        Route::get('categories', 'CategoryController@index')->name('categories');
        Route::get('categories/add', 'CategoryController@add')->name('category.add');
        Route::post('categories/create', 'CategoryController@create')->name('category.create');
        Route::get('categories/{id}/edit', 'CategoryController@edit')->name('category.edit');
        Route::post('categories/{id}/update', 'CategoryController@update')->name('category.update');

        // Size Controller
        Route::get('sizes', 'SizeController@index')->name('sizes');
        Route::get('sizes/add', 'SizeController@add')->name('size.add');
        Route::post('sizes/create', 'SizeController@create')->name('size.create');
        Route::get('sizes/{id}/edit', 'SizeController@edit')->name('size.edit');
        Route::post('sizes/{id}/update', 'SizeController@update')->name('size.update');
        Route::get('sizes/{id}/delete', 'SizeController@delete')->name('size.delete');

        // Color Controller
        Route::get('colors', 'ColorController@index')->name('colors');
        Route::get('colors/add', 'ColorController@add')->name('color.add');
        Route::post('colors/create', 'ColorController@create')->name('color.create');
        Route::get('colors/{id}/edit', 'ColorController@edit')->name('color.edit');
        Route::post('colors/{id}/update', 'ColorController@update')->name('color.update');
        Route::get('colors/{id}/delete', 'ColorController@delete')->name('color.delete');

        // Product Controller
        Route::get('products', 'ProductController@index')->name('products');
        Route::get('products/add', 'ProductController@add')->name('product.add');
        Route::post('products/create', 'ProductController@create')->name('product.create');
        Route::get('products/{id}/edit', 'ProductController@edit')->name('product.edit');
        Route::post('products/{id}/update', 'ProductController@update')->name('product.update');

        Route::get('product/{id}/variations', 'ProductVariationController@index')->name('product.variations');
        Route::get('product/{id}/variation/add', 'ProductVariationController@variationInsert')->name('product.variationInsert');
        Route::post('product/{id}/variation/create', 'ProductVariationController@variationCreate')->name('product.variationCreate');
        Route::get('product/{id}/variation/edit', 'ProductVariationController@variationEdit')->name('product.variationEdit');
        Route::post('product/{id}/variation/update', 'ProductVariationController@variationUpdate')->name('product.variationUpdate');
        
        // Banner Controller
        Route::get('banners', 'BannerController@index')->name('banners');
        Route::get('banners/add', 'BannerController@add')->name('banner.add');
        Route::post('banners/create', 'BannerController@create')->name('banner.create');
        Route::get('banners/{id}/edit', 'BannerController@edit')->name('banner.edit');
        Route::post('banners/{id}/update', 'BannerController@update')->name('banner.update');
        Route::get('banners/{id}/delete', 'BannerController@delete')->name('banner.delete');

        Route::get('users','DashboardController@users')->name('users');
        
        // Offer Controller
        Route::get('offers', 'OfferController@index')->name('offers');
        Route::get('offers/add', 'OfferController@add')->name('offer.add');
        Route::post('offers/create', 'OfferController@create')->name('offer.create');
        Route::get('offers/{id}/edit', 'OfferController@edit')->name('offer.edit');
        Route::post('offers/{id}/update', 'OfferController@update')->name('offer.update');
        Route::get('offers/{id}/delete', 'OfferController@delete')->name('offer.delete');

        Route::get('orders','DashboardController@orders')->name('orders');
        Route::get('orders/{id}/detail','DashboardController@orderDetail')->name('orderDetail');
        Route::post('orders/{id}/statusChange', 'DashboardController@statusChange')->name('statusChange');

    });
});
Route::group(['namespace' => 'Admin', 'as' => 'api.'], function () {
    Route::post('subCategory', 'ProductController@subCategory')->name('subCategory');
});