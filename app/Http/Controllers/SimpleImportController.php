<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimpleImportController extends Controller
{
    public function importForm()
    {
        return view('simple-import');
    }
    
    public function import(Request $request)
    {
        return 'Import berhasil! File: ' . $request->file('file')->getClientOriginalName();
    }
}