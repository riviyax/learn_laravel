<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserControl extends Controller
{
    public function register(Request $request)
    {
        $incomingData = $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3|max:8',
        ]);

        $user = User::create([
            'name' => $incomingData['name'],
            'email' => $incomingData['email'],
            'password' => bcrypt($incomingData['password']),
        ]);

        // Put this at the very top of your register function to see what data Laravel is seeing

        auth()->login($user);
        return redirect('/');
    }

    public function login(Request $request)
    {
        $incomingData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3|max:8',
        ]);

        if (auth()->attempt(['email' => $incomingData['email'], 'password' => $incomingData['password']])) {
            $request->session()->regenerate();
            return redirect('/');
        } else {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
    }
}
