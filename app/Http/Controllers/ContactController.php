<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
        //add or insert data into contact table
    public function adddata(Request $req)
    {
         $req->validate( ['name'=>'required|max:10',
                        'email'=>'required|email|unique:users'
                        ,'message'=>'required|max:1000'
                        ]); //Validates the input data.
                                    
                        $menus=new Contact; 
                        $menus->name=$req->name; 
                        $menus->email=$req->email; 
                        $menus->message=$req->message; 
                        $menus->save(); 
                        return redirect('contact'); //
    }

    public function listnew() //listnew function will fetch all members from database and return view lists with data
    {
        $data=Contact::all(); //fetch codemembers from database using model Member
        return view('contact_lists',['contacts'=>$data]);//return view lists and pass data to it, here members is a key and $data is the value which contains all members data
   //lists view page name is lists.blade.php
    }

    public function delete($id)
    {
        $data=Contact::find($id);
        $data->delete($id);
        return redirect('/contact_lists');
    }
}
                                                        //redirect() → always goes to a route (URL).   view() → directly shows a Blade page.