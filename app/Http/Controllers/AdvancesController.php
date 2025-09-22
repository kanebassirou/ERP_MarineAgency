<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvancesController extends Controller
{
    public function index(){
        return view('request.advances.index');
    }
}
