<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    //

    public function index() {
        return view('welcome');
    }
    public function aboutUs(){
        return view('pages.about');
    }

    public function sermon(){
        return view('pages.sermon');
    }

    public function contactUs(){
        return view('pages.contact');
    }

    public function event(){
        return view('pages.event');
    }

    public function blog(){
        return view('pages.blog');
    }

    public function blogDetails(){

    }
}
