<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class LoginController extends Controller
{
       public function login()
    {
        return view("auth.login");

    }


        public  function loginUser(Request $request)
        {
            $request->validate(['email'=>'required|email','password'=>'required|min:5']);
            $user=User::where('email','=',$request->email)->first(); 
            if($user)                                       
            {
                if(Hash::check($request->password,$user->password)) 
                {
                    $request->session()->put('loginId',$user->id);   
                    return redirect('dashboard');
                }
                else
                {
                    return back()->with('fail','This password is not match'); 

                }
            }
            else
            {     
                return back()->with('fail', 'This email is not registered');
            }
                
        }
        public function dashboard()
        {
            $data=array();                       //Creates an empty array named $data.
            if(Session::has('loginId'))       //Checks if there’s a loginId saved in the session.
            {
                $data=User::where('id','=',Session::get('loginId'))->first();
                return view('auth.dashboard',compact('data'));
            }
        }
        public function logout()
        {
            if(Session::has('loginId'))
            {
                Session::pull('loginId');  /// while we remove session we use pull() method
                return redirect('login');
            }
        }
}
