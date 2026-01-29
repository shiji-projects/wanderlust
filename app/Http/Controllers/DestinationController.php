<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;

class DestinationController extends Controller
{
    public function adddestinationadmin(Request $req)
    {
       $req->validate([
            'image'=>'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'country'=>'required|max:100',
            'description'=>'required|max:1000'
        ]); 

        $destination=new Destination();

        if($req->file('image'))  
        {
            $file=$req->file('image');
            $filename=date('YmdHi').$file->getClientOriginalName(); // here date is system's date and time //This will create a unique filename based on the current date and time and it combined with the original // name of the file// $file->move(public_path('public/image'),$filename);
            $file->move(public_path('images'), $filename);
            $destination->image=$filename;
        }

        $destination->country = $req->country; 
        $destination->description = $req->description;
        $destination->save();
        return redirect()->route('destinations'); 
}


    public function index()
    {
        $data = Destination::latest()->get();
       return view('destinations_list',['destinations'=>$data]);

    }


  public function viewdata($id)
    {
        $data = Destination::find($id);
        return view('destinations_edit',['destinations'=>$data]);
    }



    public function update(Request $req)
    {
        $dest=Destination::find($req->id); //find the member by id
         if ($req->hasFile('image')) 
        {
        $file = $req->file('image');
        $filename = date('YmdHi') . $file->getClientOriginalName();
        $file->move(public_path('images'), $filename);
        $dest->image = $filename;
        }
        $dest->country=$req->country; //update name field with new value
        $dest->description=$req->description; 
        $dest->save(); 
        return redirect('destinationlist');
    }

    public function delete($id)
    {
        $data = Destination::find($id);
        $data->delete($id);
        return redirect('destinationlist');
    }


    public function destinationuserlist()
    {
        $destlist = Destination::all();
        return view('destinations', ['lists' => $destlist]);
    }


    

    public function destinationuserlist1()
    {
        return Destination::limit(8)->get();    // Do NOT return views from data-fetching methods when combining multiple data sources.
                                            // Only return the raw data and aggregate them in your route or a dedicated controller method.

    }


    public function show($id)
    {                                                 // Find the destination by ID or fail
        $destination = Destination::findOrFail($id); // findOrFail used to check if the id exists, if not it throws a 404 error
        return view('destination_detail', compact('destination'));
    }


}