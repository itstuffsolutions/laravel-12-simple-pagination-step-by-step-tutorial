<?php
  
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use App\Models\User;
 
class UserController extends Controller
{ 
    public function index(Request $request){

        $search = $request->search;
        if(!empty($search)){
           $users = User::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        })
        ->simplePaginate(5)
        ->withQueryString(); 
        }
        else{
           $users = User::orderBy("id")->simplePaginate(5)->withQueryString();
        }
        
        return view('list',compact('users'));
    }
 
}