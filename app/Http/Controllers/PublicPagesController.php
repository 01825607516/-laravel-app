<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicPagesController extends Controller
{
    public function about() {
        return view('pages.about');
    }

    public function features() {
        return view('pages.features');
    }

    public function contact() {
        return view('pages.contact');
    }
}