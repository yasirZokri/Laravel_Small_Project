<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Container\Attributes\Auth as AttributesAuth;

class authManager extends Controller
{
    public function login()
    {
        return view("auth.login");
    }

    public function loginPost(LoginRequest $request)
    {


        $authNow = $request->validated();
        if(Auth::attempt($authNow))
        {
            return redirect()->intended(route('home'));
        }

        return back()->withErrors('email', 'The email was not correct!')->onlyInput('email');
    }
}
