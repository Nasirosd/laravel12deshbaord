<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $products=  product::all();
      return view('backend.products.index ', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //$products=  product::all();
      return view('backend.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product =new product;
        $request->validate([
            'name' => 'required|max:50|min:5',
            'details' =>'required',
            'price' =>'required',
            'quantity' =>'required'
        ]);
        
           $product->name= $request->name;
            $product-> description= $request->details;
            $product->price= $request->price;
            $product->quantity= $request->quantity;
        
        $product->save();
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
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
        //
    }
}
