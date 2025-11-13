<?php

namespace App\Http\Controllers;

use App\Models\Writer;
use Illuminate\Http\Request;

class WriterController extends Controller
{
    //
    public function getWriters() {
        $writers = Writer::get();
        // select * from Writers

        // var_dump($writers);
        // die();
        // dd($writers);

        return view('writers.index', compact('writers'));
    }
}
