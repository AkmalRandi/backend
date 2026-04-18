<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// =============================================
// ROUTE API UNTUK DIPANGGIL FRONTEND
// =============================================

// Endpoint sapaan (yang akan dipanggil frontend Laravel Anda)
$router->get('/api/salam', function () {
    return response()->json([
        'pesan' => 'Halo, saya dari Ronlado Real Madrdi!',
        'status' => 'sukses',
        'waktu' => date('Y-m-d H:i:s')
    ]);
});

$router->get('/api/users', function () {
    return response()->json([
        ['id' => 1, 'nama' => 'Ronaldo'],
        ['id' => 2, 'nama' => 'Messi'],
        ['id' => 3, 'nama' => 'Neymar'],
    ]);
});

$router->post('/api/simpan', function (Request $request) {
    return response()->json([
        'status' => 'Data diterima',
        'data' => $request->all()
    ]);
});

// Nanti kalau mau tambah endpoint lain, contoh:
// $router->get('/api/users', 'UserController@getAllUsers');
// $router->post('/api/login', 'AuthController@login');
// $router->get('/api/products', 'ProductController@index');