<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CedisController extends Controller
{
    public function index()
    {
        return view('admin.cedis.index');
    }
}
