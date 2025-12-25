<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index($prenom = 'Ahmed', $nom = 'Ghozzi')
    {
        return view('welcome', ['fname' => $prenom, 'lname' => $nom]);
    }
}
