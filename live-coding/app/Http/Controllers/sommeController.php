<?php

namespace App\Http\Controllers;
use App\Services\calculatriseService;

use Illuminate\Http\Request;

class sommeController extends Controller
{
    public function additionDeuxNombre($x,$y,calculatriseService $calculator){
        $somme=$calculator->addition($x,$y);
        return view('calculatrice',compact("x","y","somme"));
    }
}
