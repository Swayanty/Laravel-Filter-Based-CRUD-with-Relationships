<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use App\Models\Color;

class ProductController extends Controller
{
    // FRONTEND FILTER PAGE
public function index(Request $request)
{
    $query = Product::with(['category', 'sizes', 'colors']);

    // Filter by category
    if ($request->category_id) {
        $query->where('category_id', $request->category_id);
    }

    // Filter by size
        // whereHas() is a special Eloquent method used for filtering by relationships.
    // The sizes represents the name of the relationship method defined in your Product model, not the database table.
//This is an anonymous function (closure), which defines the condition for the related sizes table.
// $q is a query builder for the sizes table.
// use($request) allows the closure to access the $request variable from the outer scope.
// $q->where('size_id', $request->size_id);
// This is the actual filter condition.
    if ($request->size_id) {
        $query->whereHas('sizes', function($q) use($request){
            $q->where('sizes.id', $request->size_id);
        });
    }

    // Filter by color
    if ($request->color_id) {
        $query->whereHas('colors', function($q) use($request){
            $q->where('colors.id', $request->color_id);
        });
    }

    // Filter by price range
    if ($request->price_range) {
        [$min, $max] = explode('-', $request->price_range);
        $query->whereBetween('price', [(int)$min, (int)$max]);
    }

    // Search by name
    if ($request->search) {
        $query->where('name', 'like', "%{$request->search}%");
    }

    return view('frontend.product', [
        'products'   => $query->get(),
        'categories' => Category::all(),
        'sizes'      => Size::all(),
        'colors'     => Color::all(),
    ]);
}



    // ADMIN CREATE PAGE
    public function create()
    {
        return view('product.create', [
            'categories' => Category::all(),
            'sizes'      => Size::all(),
            'colors'     => Color::all(),
        ]);
    }


    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'sizes'       => 'required|array',
            'colors'      => 'required|array',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload image
        $file = $request->file('image');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads'), $filename);
        $request->merge(['image' => '/uploads/' . $filename]);

        // Create product
        $product = Product::create($request->all());

        // Attach many-to-many
        $product->sizes()->attach($request->sizes);
        $product->colors()->attach($request->colors);

        return redirect()->route('product.front');
    }


    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('product.edit', [
            'product'    => $product,
            'categories' => Category::all(),
            'sizes'      => Size::all(),
            'colors'     => Color::all(),
        ]);
    }


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validation
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'sizes'       => 'required|array',
            'colors'      => 'required|array',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // If new image uploaded
        if ($request->hasFile('image')) {

            // delete old image
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            // upload new image
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $request->merge(['image' => '/uploads/' . $filename]);
        }
        $product->update($request->all());

        $product->sizes()->sync($request->sizes);
        $product->colors()->sync($request->colors);

        return redirect()->route('product.front');
    }


    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('product.front')->with('success', 'Product deleted successfully');
    }


    public function restore($id)
    {
        Product::withTrashed()->where('id', $id)->restore();
        return redirect()->route('product.front');
    }


// Show form for adding a product to a specific category
public function createForCategory($category_id)
{
    $category = Category::findOrFail($category_id);

    return view('category.products', [
        'category_id' => $category->id,
        'sizes'       => Size::all(),
        'colors'      => Color::all(),
    ]);
}

// Store product for that category
public function storeForCategory(Request $request, $category_id)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric',
        'description' => 'nullable|string',
        'sizes'       => 'array',
        'colors'      => 'array',
        'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Upload image
    $file = $request->file('image');
    $filename = time() . '.' . $file->getClientOriginalExtension();
    $file->move(public_path('uploads'), $filename);

    // Create product
    $product = Product::create([
        'name'        => $request->name,
        'price'       => $request->price,
        'description' => $request->description,
        'category_id' => $category_id,
        'image'       => '/uploads/' . $filename,
    ]);

    // Attach pivot relations
    $product->sizes()->attach($request->sizes);
    $product->colors()->attach($request->colors);

    return redirect()->route('category.index')->with('success', 'Product added successfully');
}


}



    

