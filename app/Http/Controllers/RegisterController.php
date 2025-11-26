<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RegisterController extends Controller
{
    function registerPost(RegisterRequest $request)
    {
        $user = new User();

        $user->name = $request->fullName;
        $user->email = $request->email;
        $user->password = hash::make($request->password); // 🔥 مهم جدًا

        if ($user->save()) {
            return redirect(route("login"))->with('success', 'Registration completed successfully!');
        }

        return redirect(route("register"))->with('failed', 'Registration failed.');
    }

    public function register()
    {
        return view('auth.register');
    }
}
