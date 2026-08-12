<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Native\Mobile\Facades\Dialog;
use Native\Mobile\Facades\Network;


/*
|--------------------------------------------------------------------------
| Test Dialog
|--------------------------------------------------------------------------
*/

Route::get('/test-dialog', function (Request $request) {

    $title = $request->query('title', 'Hello');

    $message = $request->query(
        'message',
        'This item has been added to your favorites.'
    );

    Dialog::alert(
        $title,
        $message
    );

    return back();

})->name('test.dialog');


/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Other Pages
|--------------------------------------------------------------------------
*/

Route::get('/profile', function () {
    return view('profile');
})->name('profile');


Route::get('/favorites', function () {
    return view('favorites');
})->name('favorites');


Route::get('/explore', function () {
    return view('explore');
})->name('explore');


Route::get('/product/details', function () {
    return view('product_details');
})->name('product_details');


Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');


Route::get('/login', function () {
    return view('login');
})->name('login');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');


/*
|--------------------------------------------------------------------------
| Offline Page
|--------------------------------------------------------------------------
*/

Route::get('/offline', function () {
    return view('offline');
})->name('offline');


/*
|--------------------------------------------------------------------------
| Network Test
|--------------------------------------------------------------------------
*/

Route::get('/check-network', function () {

    try {

        $status = Network::status();

        if (!$status->connected) {

            return response()->json([
                'connected' => false,
                'type' => $status->type ?? 'unknown',
                'message' => 'No internet connection.',
            ]);

        }

        return response()->json([
            'connected' => true,
            'type' => $status->type ?? 'unknown',
            'message' => 'Internet connection is available.',
        ]);

    } catch (\Throwable $e) {

        return response()->json([
            'connected' => false,
            'error' => $e->getMessage(),
        ], 500);
    }

})->name('check.network');