<?php

namespace App\Http\Controllers;

abstract class Controller
{
    function ViewHome()
    {
        return view('welcome');
    }
}
