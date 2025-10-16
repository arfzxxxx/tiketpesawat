<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminScanController extends Controller
{
    public function index()
    {
        return view('admin.scan');
    }
}
