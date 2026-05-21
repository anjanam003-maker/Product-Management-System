<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Catogary;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function index(){
        $pro = Product::with('category')->get();
        $cat = Catogary::all();

        return view('dashboard', compact('pro', 'cat'));
    }
    public function update(Request $request, $id)
    {
        $pro = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category_id' => 'required'
        ]);

        $pro->update($data);

        return redirect()->back()->with('success', 'Product updated successfully');
    }
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category_id' => 'required'
        ]);
        
        Product::create($validate);

        return redirect()->back()->with('success', 'Product added successfully');
        
       // $pro = Product::create($validate)->load('category');
        
        /*  'message' => 'Product added successfully',
            'product' => $pro
        ], 201);*/

            //return redirect()->back()->with('success', 'Product added successfully');
        }
    
}
