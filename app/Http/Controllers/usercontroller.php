<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class usercontroller extends Controller
{
    public function reg()
    {
        return view('register');
    }
    public function save(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|numeric|digits:10',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Name required.',
            'phone.required' => 'Phone no. required.',
            'phone.numeric' => 'Only numbers can be entered.',
            'phone.digits' => 'Must have 10 digits.',
            'email.required' => 'Email required.',
            'email.email' => 'Only enter valid email.',
            'email.unique' => 'This email already exists.',
            'password.required' => 'Enter password.',
            'password.min' => 'Minimum 6 characters required.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);
        User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect('/products');
    }
    public function loginpg()
    {
        return view('login');
    }
    public function login(Request $request)
    {

        $credential = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credential)) {
            return redirect('/products');
        } else {
            return "error";
        }
    }
}
