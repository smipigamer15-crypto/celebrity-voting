<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Celebrity;

class CelebrityController extends Controller
{
    public function show($id)
    {
        $celebrity = Celebrity::findOrFail($id);
        return view('celebrity.show', compact('celebrity'));
    }
}