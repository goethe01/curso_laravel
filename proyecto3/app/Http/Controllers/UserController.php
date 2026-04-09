<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Container\Attributes\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        $users = User::where('age', '>=', 20)->get();

        return view('user.index',["users" => $users]);



    }
    public function create(){
        $user = new User;
        $user -> name = "juanjo";
        $user -> email = "juanjo@gmail.com";
        $user -> password = Hash::make("123456");
        $user -> age = 25;
        $user -> address = "Diagonal 79";
        $user -> zip_code = "223332323";
        $user -> save();


        User::create([
            "name" => "Ruiz",
            "email" => "Ruiz@gmail.com",
            "password" => Hash::make("123456"),
            "age" => 19,
            "address" => "diagonal 80",
            "zip_code" => 1212121212,
        
        ]);

        User::create([
            "name" => "Luis",
            "email" => "Luis@gmail.com",
            "password" => Hash::make("123456"),
            "age" => 23,
            "address" => "diagonal 10",
            "zip_code" => 1212121212,
        
        ]);

        return redirect()->route('user.index');
    }
}
