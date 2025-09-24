<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(){
        $title = 'Suda';

        return view('home', [
            'title' => $title
        ]);
    }
}
