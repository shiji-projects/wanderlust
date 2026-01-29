<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class PackageController extends Controller
{
    public function addPackage(Request $req)
    {
        $req->validate([
            'country'=>'required|max:100',
            'description'=>'required|max:1000',
            'price'=>'required|numeric',
            'image'=>'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]); 
        $package=new Package();
        $package->country = $req->country; 
        $package->description = $req->description; 
        $package->price = $req->price; 

        if($req->file('image'))  
        {
            $file=$req->file('image');
            $filename=date('YmdHi').$file->getClientOriginalName(); // here date is system's date and time //This will create a unique filename based on the current date and time and it combined with the original // name of the file// $file->move(public_path('public/image'),$filename);
            $file->move(public_path('images'), $filename);
            $package->image=$filename;
        }

        $package->save();
        return redirect()->route('packages');

    }
  
  
  
    public function index()
    {
        $data = Package::all(); 
        $data = Package::latest()->get(); // uses created_at by default
       return view('packages_list',['packages'=>$data]);
    }


    public function showdata($id)
    {
        $data = Package::find($id);
        return view('packages_edit',['packages'=>$data]);
    }


    public function update(Request $req,$id)
    {
        $pkg=Package::find($id);         // Use the $id from the URL directly
        $pkg->country=$req->country;    //update name field with new value
        $pkg->description=$req->description; 
        $pkg->price=$req->price; 

         if ($req->hasFile('image'))
        {
        $file = $req->file('image');
        $filename = date('YmdHi') . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        $pkg->image = $filename;
        }
    
        $pkg->save(); 
        return redirect('packageslist');
    }

    public function delete($id)
    {
        $data = Package::find($id);
        $data->delete($id);
        return redirect('packageslist');
    }



    //for userside viewing packages
    public function packageuserlist()
    {
        $pkglist = Package::all();
        return view('packages', ['lists' => $pkglist]);
    }





    public function packageuserlist1()
{
    return Package::limit(6)->get();
}

    public function show($id)
    {
        $package = Package::find($id);
        return view('package_details', ['package' => $package]);
    }

}
















// so in addpackage()we use return redirect and in the index() we use  the return view right?
// you got it right 
// addPackage() (POST form submit):

// Purpose → process the form, save data in DB.

// After saving → you don’t want to stay on the same form page (else refreshing re-submits the form).

// So → you redirect the browser to another route (usually the listing page /packages).

// return redirect('/packages');


// index() (GET request):

// Purpose → fetch data from DB and display it.

// So → you return a view with the data.

// return view('packages_list', ['packages' => $data]);
