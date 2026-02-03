<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::latest()->get()
        );
    }

    public function store(Request $request)
    {
        $images = [];

        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $image) {
                $name = time().'_'.$image->getClientOriginalName();
                $image->move(public_path('products'), $name);
                $images[] = $name;
            }
        }

        Product::create([
            'product_name'        => $request->product_name,
            'product_price'       => $request->product_price,
            'product_description' => $request->product_description,
            'product_images'      => $images
        ]);

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        return response()->json(Product::findOrFail($id));
    }

    public function removeImage(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $images = $product->product_images;

        if (($key = array_search($request->image, $images)) !== false) {

            unset($images[$key]);

            $path = public_path('products/'.$request->image);
            if (file_exists($path)) {
                unlink($path);
            }

            $product->update([
                'product_images' => array_values($images)
            ]);
        }

        return response()->json(['success' => true]);
    }


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $images = $product->product_images ?? [];

        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $image) {
                $name = time().'_'.$image->getClientOriginalName();
                $image->move(public_path('products'), $name);
                $images[] = $name;
            }
        }

        $product->update([
            'product_name'        => $request->product_name,
            'product_price'       => $request->product_price,
            'product_description' => $request->product_description,
            'product_images'      => $images
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->product_images) {
            foreach ($product->product_images as $img) {
                @unlink(public_path('products/'.$img));
            }
        }

        $product->delete();
        return response()->json(['success' => true]);
    }


}
