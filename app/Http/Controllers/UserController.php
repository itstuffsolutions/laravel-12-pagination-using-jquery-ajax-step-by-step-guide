<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
 
class UserController extends Controller
{ 
    public function index(Request $request){

        $users = User::orderBy("id")->paginate(5);

        if($request->ajax())
        {
            return view('pagination', compact('users'))->render();
        }
        
        return view('list',compact('users'));
    }

 
}