<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeavesController extends Controller
{
    public function index(){
        return view('request.leaves.index');
    }

    public function create(){
        return view('request.leaves.create');
    }
}
