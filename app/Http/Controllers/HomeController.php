<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $properties = Property::where(["isActive"=>1])->get();
        return view("home", ["properties"=> $properties ]);
    }
}
