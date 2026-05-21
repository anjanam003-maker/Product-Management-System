<?php

namespace App\Http\Controllers;
use App\Models\Catogary;
use Illuminate\Http\Request;

class catogarycontroller extends Controller
{
    public function index(){
        $cats = Catogary::all(); 
        return view('category', compact('cats'));
    }
    public function store(Request $request){

        $validate = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        $cat = Catogary::create($validate);
        return redirect()->back();
    }
    public function update(Request $request, $id)
    {
        $cat = Catogary::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
        ]);

        $cat->update($data);

        return redirect()->back()->with('success', 'Category updated successfully');
    }
    public function delete($id)
    {
        Catogary::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Category deleted successfully');
    }
}
