<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class RatingController extends Controller
{
    public function index()
    {
        return view('rating.index');
    }
}