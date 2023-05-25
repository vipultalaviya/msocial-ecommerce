<?php

namespace App\Http\Controllers\Admin;

use Session;
use App\Models\Size;
use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use App\Models\Variation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductVariationController extends Controller
{
    public function index($id)
    {
        if(!$product = Product::find($id)) {
            return redirect()->back();
        }

        $variations = Variation::with(['color', 'size'])->where('product_id', $product->id)->paginate(10);

        return view('admin.productVariation.list', [
            'product' => $product,
            'variations' => $variations
        ]);
    }
    public function variationInsert($id)
    {
        if(!$product = Product::find($id)) {
            return redirect()->back();
        }

        return view('admin.productVariation.add', [
            'colors' => Color::active()->get(),
            'sizes' => Size::active()->get(),
            'product' => $product,
        ]);
    }

    public function variationCreate(Request $request, $id)
    {
        if(!$product = Product::find($id)) {
            return redirect()->back();
        }

        $this->validate($request, [
            'colorId' => 'required|exists:colors,id',
            'sizes' => 'required|array|min:1',
            'purchase_price' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'qty' => 'required|numeric|min:1',
            'images' => 'required|array|min:1',
            'discount' => 'nullable|numeric',
        ]);
        $images = [];
        for ($j = 0; $j < count($request->file('images')); $j++) {
            $tempName = strtolower(str_slug($request->get('name'))).'-'.uniqid().'.'.$request->file('images')[$j]->extension();
            $imagename = str_replace(' ', '-', $tempName);
            $request->file('images')[$j]->move(public_path("products/images"), $imagename);
            $images[] = $imagename;
        }

        for ($i = 0; $i < count($request->get('sizes')); $i++) {
            Variation::create([
                'product_id' => $product->id,
                'color_id' => $request->get('colorId'),
                'size_id' => $request->get('sizes')[$i],
                'images' => implode(',', $images),
                'purchase_price' => $request->get('purchase_price'),
                'price' => $request->get('price'),
                'qty' => $request->get('qty'),
                'discount' => $request->get('discount'),
            ]);
        }

        return redirect(route('admin.product.variationInsert', ['id' => $product->id]))->with('success','Product Variation has been inserted successfully.');

    }    

    public function variationEdit($id)
    {
        if(!$variation = Variation::find($id)) {
            return redirect()->back();
        }

        return view('admin.productVariation.edit', [
            'variation' => $variation,
            'colors' => Color::active()->get(),
            'sizes' => Size::active()->get(),
            'products' => Product::active()->get(),
            'images' => explode(',', $variation->images)
        ]);
    }

    public function variationUpdate(Request $request, $id)
    {
        if(!$variation = Variation::find($id)) {
            return redirect()->back();
        }

        $this->validate($request, [
            'productId' => 'required|exists:products,id',
            'colorId' => 'required|exists:colors,id',
            'sizeId' => 'required|exists:sizes,id',
            'purchase_price' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'qty' => 'required|numeric|min:0',
            'images' => 'nullable|array|min:1',
            'discount' => 'nullable|numeric',
        ]);
        $product = Product::find($request->get('productId'));
        if($request->file('images')) {
            $images = [];
            for ($j = 0; $j < count($request->file('images')); $j++) {
                $tempName = strtolower(str_slug($product->name)).'-'.uniqid().'.'.$request->file('images')[$j]->extension();
                $imagename = str_replace(' ', '-', $tempName);
                $request->file('images')[$j]->move(public_path("products/images"), $imagename);
                $images[] = $imagename;
            }
            $storeImages = explode(',', $variation->images);
            // Image delete
            // for ($i = 0; $i < count($storeImages); $i++) {
            //     dd($storeImages[$i]);
            //     \Storage::disk('public')->delete("products/images/".$storeImages[$i]);
            // }
            $variation->images = implode(',', $images);

        }

        $variation->product_id = $request->get('productId');
        $variation->color_id = $request->get('colorId');
        $variation->size_id = $request->get('sizeId');
        $variation->purchase_price = $request->get('purchase_price');
        $variation->price = $request->get('price');
        $variation->qty = $request->get('qty');
        $variation->discount = $request->get('discount');
        $variation->save();

        return redirect(route('admin.product.variationEdit', ['id' => $variation->id]))->with('success','Product Variation has been Updated successfully.');
    }
}
