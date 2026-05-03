<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index():View
    {
        $products=Product::latest()->paginate(10);
        return view('products.index',compact('products'));
    }
   
    public function create():View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse 
     {
       $validated = $request->validate([
            'image'      =>'required|image|mimes:png,jpg,jpeg|max:2000',
            'title'      =>'required|min:5',
            'description'=>'required|min:10',
            'price'      =>'required|numeric',
            'stock'=>'required|numeric',
        ]);
        $image = $request->file('image');
        $image -> storeAs('products',$image->hashName());
        Product::create([
            'image'      =>$image->hashName(),
            'title'      =>$request->title,
            'description'=>$request->description,
            'price'      =>$request->price,
            'stock'      =>$request->stock,
        ]);
        return redirect()->route('products.index')->with(['success'=>'Product created successfully']);
    }

    public function show(string $id)
    {
        $product=Product::findOrFail($id);
        return view ('products.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product=Product::findOrFail($id);
        return view ('products.edit', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
         $validated = $request->validate([
            'image'      =>'required|image|mimes:png,jpg,jpeg|max:2000',
            'title'      =>'required|min:5',
            'description'=>'required|min:10',
            'price'      =>'required|numeric',
            'stock'=>'required|numeric',
        ]);
        $product=Product::findOrFail($id);

        if($request-> hasFile('image'))
        {
            Storage::delete('products/'.$product->image);
            $image = $request->file('image');
            $image -> storeAs('products',$image->hashName());
            $product->update([
                'image'      =>$image->hashName(),
                'title'      =>$request->title,
                'description'=>$request->description,
                'price'      =>$request->price,
                'stock'      =>$request->stock,
            ]);
            $product=Product::findOrFail($id);

            if ($request-> hasFile('image'))
            {
                Storage::delete('products/'.$product->image);
                $image = $request->file('image');
                $image -> storeAs('products',$image->hashName());
                $product->update([
                    'image'      =>$image->hashName(),
                    'title'      =>$request->title,
                    'description'=>$request->description,
                    'price'      =>$request->price,
                    'stock'      =>$request->stock,
                ]);
            } else {
                $product->update([
                    'title'      =>$request->title,
                    'description'=>$request->description,
                    'price'      =>$request->price,
                    'stock'      =>$request->stock,
                ]);
            }
        }
        return redirect()->route('products.index')->with(['success'=>'Product updated successfully']);
    }
    public function destroy(string $id): RedirectResponse
    {
        $product=Product::findOrFail($id);
        Storage::delete('products/'.$product->image);
        $product->delete();
        return redirect()->route('products.index')->with(['success'=>'Product deleted successfully and success']);
    }

}