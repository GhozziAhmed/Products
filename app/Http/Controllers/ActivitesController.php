<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivitesController extends Controller
{
    public function index() {
        return view('activites');
    }
}
