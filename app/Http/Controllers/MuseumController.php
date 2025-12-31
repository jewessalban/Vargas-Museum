<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MuseumController extends Controller
{
    public function index() {
        return view('dashboard');
    }

    public function exhibits() {
        return view('exhibits');
    }

    public function items() {
        return view('items');
    }
}
