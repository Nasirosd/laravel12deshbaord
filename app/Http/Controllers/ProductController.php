<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\Category;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products =  product::all();
        return view('backend.products.index ', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cats=  Category::all();
        
        return view('backend.products.create', compact('cats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = new product;
        $request->validate([
            'name' => 'required|max:50|min:5',
            'details' => 'required|max:300|min:5',
            'price' => 'required|gt:0',
            'quantity' => 'required|gt:0',
            'photo' => 'image|mimes:jpeg,png,jpg|max:2048',
            'category'=> 'required'
        ]);
        //uplode
        if ($request->file('photo') == "") {
            $imageName = 'nophoto.jpg';
        } else {


            $imageName = 'PR' . time() . '.' . $request->photo->extension();

            $request->file('photo')->move(public_path('backend/product_featured_photo'), $imageName);
        }
        //data insert


        $product->name = $request->name;
        $product->description = $request->details;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category;
        //$product->featured_photo = $request->file('photo');
        $product->product_featured_photo = 'backend/product_featured_photo/' . $imageName;

        $product->save();
        return redirect("products")->with('success', 'new product add succssful');
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return view('backend.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        //dd('$product');  
        $product->delete();
        return redirect("/products")->with('success', 'product deleted succssful');
    }
}
