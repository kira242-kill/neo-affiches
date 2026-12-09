<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CinemaController extends Controller
{
    //

    public function home()
    {
        return view('app');
    }

    public function galerie(){

        return view('galerie');
    }

    public function corps(){

        return view('corps');
    }

    public function contact(){

        return view('contact');
    }

    public function apropos(){
        return view('apropos');
    }
}
