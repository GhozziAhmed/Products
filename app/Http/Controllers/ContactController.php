<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create () {
        return view('contact');
    }
    public function store(Request $request) {
        return view('affiche_form', compact('request'));
    }
}
