<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function salam()
    {
        return response()->json([
            'pesan' => 'Halo dari Controller Lumen!',
            'status' => 'sukses'
        ]);
    }
}