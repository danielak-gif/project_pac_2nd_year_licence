<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EscaleController extends Controller
{
    public function import(Request $request)
    {
        dd($request->all());
    }
}
