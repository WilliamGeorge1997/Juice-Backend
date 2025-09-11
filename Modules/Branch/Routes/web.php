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

// Route::prefix('branch')->group(function() {
//     Route::get('/', 'BranchController@index');
// });

Route::prefix('admin')->group(function () {

    //Branches
    Route::resource('branches', 'BranchController');
    Route::get('branches/activate/{id}', 'BranchController@activate');
    Route::get('branches/{id}/qrcode', 'BranchController@generateQrCode')->name('branches.qrcode');

    //BranchProduct
    Route::get('branchs/{branch}/products', 'BranchProductController@index')->name('admin.branch.products');
    Route::get('branchs/{branch}/products/create', 'BranchProductController@create')->name('admin.branch.products.create');
    Route::post('branchs/{branch}/products/store', 'BranchProductController@store')->name('admin.branch.products.store');
    Route::get('branchs/{branch}/products/{product_id}/edit', 'BranchProductController@edit');
    Route::put('branchs/{branch}/products/{product_id}/update', 'BranchProductController@update');
    Route::get('branchs/{branch}/products/{product_id}/activate', 'BranchProductController@activate');
    Route::delete('branchs/{branch}/products/{product_id}/delete', 'BranchProductController@destroy');

    // Branch Product Attributes (grouped by attribute)
    Route::get('branchs/{branch}/products/{product}/attributes', 'BranchProductController@branchProductAttributes')->name('admin.branch.product.attributes');
    Route::get('branchs/{branch}/products/{product}/available-attributes', 'BranchProductController@getAvailableAttributes');
    Route::post('branchs/{branch}/products/{product}/attributes', 'BranchProductController@storeAttribute');
    Route::get('branchs/{branch}/products/{product}/attributes/{attributeId}/edit', 'BranchProductController@editBranchAttribute');
    Route::put('branchs/{branch}/products/{product}/attributes/{attributeId}', 'BranchProductController@updateBranchAttribute');
    Route::delete('branchs/{branch}/products/{product}/attributes/{attributeId}', 'BranchProductController@destroyBranchAttribute');

    // Import Routes
    Route::post('branchs/{branch}/products/import-with-attributes', 'BranchProductController@import')->name('branchs.products.import');

    // Branch Product Addons
    Route::get('branchs/{branch}/products/{product}/addons', 'BranchProductAddonController@index')->name('admin.branch.product.addons');
    Route::get('branchs/{branch}/products/{product}/available-addons', 'BranchProductAddonController@available')->name('admin.branch.product.available.addons');
    Route::post('branchs/{branch}/products/{product}/addons', 'BranchProductAddonController@store')->name('admin.branch.product.addon.store');
    Route::get('branchs/{branch}/products/{product}/addons/{addon}/edit', 'BranchProductAddonController@edit')->name('admin.branch.product.addon.edit');
    Route::put('branchs/{branch}/products/{product}/addons/{addon}', 'BranchProductAddonController@update')->name('admin.branch.product.addon.update');
    Route::delete('branchs/{branch}/products/{product}/addons/{id}', 'BranchProductAddonController@destroy')->name('admin.branch.product.addon.destroy');
    Route::delete('branchs/{branch}/products/{product}/addons/{addon}/values/{addonValueId}', 'BranchProductAddonController@destroyAddonValue')->name('admin.branch.product.addon.value.destroy');
});
