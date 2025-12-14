<?php

namespace App\Http\Controllers;
use App\Models\Category;  
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   public function index(Request $request){
    $categories = Category::all();
    return view('category.index', compact('categories'));
   }
   
   public function create(Request $request){
    return view('category.create');
   }

   public function store(Request $request){
    Category::create($request->all());
     return redirect()->route('category.index')->with('success', 'category added successfully');
   }

   public function edit(Request $request, $id){
    $category = category::find($id);
    return view('category.edit', compact('category'));
   }

   public function update(Request $request, $id){
    $category = category::findOrFail($id);
    $category->update($request->all());
    return redirect()->route('category.index')->with('success', 'category added successfully');
   }

    public function destroy(Request $request, $id) {
    $category = Category::find($id);
    $category->delete();
    return redirect()->route('category.index')->with('success', 'category deleted successfully');
    }

    // public function restore($id){
    // Category::withTrashed()->where('id', $id)->restore();
    // return redirect()->route('category.index');
    // }
}
