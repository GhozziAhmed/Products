<?php

namespace App\Http\Controllers;

use App\Models\Info;
use Illuminate\Http\Request;

class TestFormController extends Controller
{
    public function interface()
    {
        return view("info");
    }
    public function store(Request $request)
    {
        Info::create($request->all());
        return view("info_res")->with("request", $request);
    }
}
