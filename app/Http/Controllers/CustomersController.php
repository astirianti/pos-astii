<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Customers;
use Illuminate\Support\Facades\Redirect;
class CustomersController extends Controller
{
    
    public function index ()
    {
         $customers=Customers::all();
        return view('customers.index',compact('customers'));

    }

     public function create()
    {

        return view('customers.create');
    }

     public function store(Request $request)
    {
        $request->validate([
            'name' =>'required|string|max:255',
             'phone'=>'required|string|max:255',
            'address'=>'required|string',
    ]);

        Customers::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        return redirect()->route('castamer.index');
    }

    
    public function edit($id)
    {
        $dataeditcastamer = Customers::find($id);
        return view('customers.edit', compact('dataeditcastamer'));
    }

   
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string'
        ]);

        $updatedata = Customers::findOrFail($id);
        $updatedata-> update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address
        ]);

        return redirect()->route('castamer.index');
    }

    
    public function destroy($id)
    {
        Customers::where('customers_id', $id)->delete();
        return redirect()->route('castamer.index');
    }
}


