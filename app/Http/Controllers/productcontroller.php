<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Catogary;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function index(){
        $cat = Catogary::all();
        return view('dashboard',compact('cat'));
    }
    public function store(Request $request)
{

    $validate = $request->validate([
        'name'=>'required',
        'description'=>'required',
        'price' => 'required',
        'category_id' => 'required'
    ]);

    $pro = Product::create($validate)->load('catagory');
    
    return response()->json([
        'message'=>'Product added successfully',
        'product'=> $pro,
        'html'=>view('dashboard',compact('pro'))->render()
    ],201);
    //return redirect()->back()->with('success', 'Product added successfully');
}
    
}
