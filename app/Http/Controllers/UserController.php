<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index() {
        echo "Hello";
    }

    public function login() {
        session()->invalidate();
        session()->regenerateToken();

        return view('login');
    }

    public function verify(Request $request) {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)) {
            $user = User::retrieve_user($request->email);

            session()->put('user', $user);

            return redirect()->route('index');
        } else {
            return redirect()->route('login');
        }
    }

    public function register() {
        return view('register');
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:users|email',
            'password' => 'required|min:8',
            'position' => 'required'
        ]);

        if($validator->fails()) {
            print_r($validator->errors()->all());
        } else {
            $user = $validator->validated();
            $user['password'] = Hash::make($user['password']);
            User::store($user);
        }
    }

    public function departments() {
        echo "departments";
    }

    public function add_department() {
        echo "add department";
    }

    public function edit_department() {
        echo "edit department";
    }

    public function users() {
        echo "users";
    }

    public function add_user() {
        echo "add user";
    }

    public function edit_user() {
        echo "edit user";
    }
}
