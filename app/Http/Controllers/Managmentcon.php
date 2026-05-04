<?php

namespace App\Http\Controllers;

use App\Models\Managment;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;
use Symfony\Contracts\Service\Attribute\Required;

class Managmentcon extends Controller
{
    public function index(Request $request){
        $search = $request->query('search','');

        $manage = Managment::query();

        if($search){
            $manage->where(function($query) use ($search){
                $query->where('name','like',"%$search%")
                    ->orWhere('price','like',"%$search%")
                    ->orWhere('description','like',"%$search%");
            });
        }

        $manage = $manage->get();

        return view('index', compact('manage','search'));
    }
    public function create(){
        return view('create');
    }
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'price'=>'required|numeric',
            'description'=>'required'
        ],[
            'name.required'=>'Name required.',
            'price.required'=>'Price required.',
            'description.required'=>'Fill the column.'
        ]);

        Managment::create([
        'name'=>$request->name,
        'price'=>$request->price,
        'description'=>$request->description
        ]);
        return redirect('/management')->with('success','Saved successfully.');
    }
    public function edit($id){
        $manage=Managment::findOrFail($id);
        return view('edit',compact('manage'));
    }
    public function update(Request $request,$id){
        $manage=Managment::find($id);
        $manage->update($request->all()); 

        return redirect('/management')->with('success','Updated successfully.');
    }
    public function delete($id){
        $manage = Managment::findOrFail($id);
        $manage->delete();

        return redirect('/management');
    }
}
