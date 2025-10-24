<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;

class usercontroller extends Controller
{

public function index()
{
    return view('index');
}
public function name()
{
    $Fname ="Ashley Bryle I. Velasco";
    $age= "24";
    $address= "Philippines";
    $Occupation="College Instructor";
    $email= "ashergio.v@gmail.com";
    $hobbies1="Playing games";
    $hobbies2="Foodtrip";
    $hobbies3="Watching movies";
    $skills1="Developer (PHP & Python)";
    $skills2="Gamer";
    $skills3="UI/UX Design";
return view('student',compact('Fname','age','address','Occupation','email','hobbies1','hobbies2','hobbies3','skills1','skills2','skills3'));
    }

    public function edit()
{
    return "Edit Data";
}

    public function update()
{
    return "Update mo to";
}

public function delete()
{
    return "Delete mo yan";
}

}
