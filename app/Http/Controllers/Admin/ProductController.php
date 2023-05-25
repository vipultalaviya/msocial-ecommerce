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

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::latest();
        
        return view('admin.product.list', [
            'products' => $products->paginate(10)
        ]);
    }

    public function add()
    {
        return view('admin.product.add', [
            'categories' => Category::parents()->active()->get(),
            'colors' => Color::active()->get(),
            'sizes' => Size::active()->get(),
        ]);
    }

    public function create(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'hsn_code' => 'required',
            'categoryId' => 'required|exists:categories,id',
            'chart' => 'required|image',
            'description' => 'required',
            // 'meta_keyword' => 'required',
            // 'meta_description' => 'required',
        ]);

        $lastId = (Product::latest()->first() ? Product::latest()->first()->id : 1);
        $file = $request->file('chart');

        $product = Product::create([
            'name' => trim($request->get('name')),
            'hsn_code' => trim($request->get('hsn_code')),
            'slug' => trim(str_slug($request->get('name')).date('YmdHis').$lastId),
            'category_id' => $request->get('categoryId'),
            'description' => $request->get('description'),
            'meta_keyword' => $request->get('meta_keyword') ?: NULL,
            'meta_description' => $request->get('meta_description') ?: NULL,
            'chart' => $this->storeImage($request, str_slug($request->get('name')), "products/chart-images", "chart"),
        ]);

        return redirect(route('admin.product.variationInsert', ['id' => $product->id]))->with('success','Product has been inserted successfully.');        
    }

    public function edit($id)
    {
        if(!$product = Product::find($id)) {
            return redirect()->back();
        }
        
        return view('admin.product.edit', [
            'product' => $product,
            'categories' => Category::parents()->active()->get(),
        ]);

        return view('admin.product.update');
    }

    public function update(Request $request, $id)
    {
        if(!$product = Product::find($id)) {
            return redirect()->back();
        }

        $this->validate($request, [
            'name' => 'required',
            'hsn_code' => 'required',
            'categoryId' => 'nullable|exists:categories,id',
            'chart' => 'nullable|image',
            'description' => 'required',
            // 'meta_keyword' => 'required',
            // 'meta_description' => 'required',
        ]);

        if($request->get('categoryId')) {
            $product->category_id = $request->get('categoryId');
        }

        if ($request->file('chart')) {
            unset($product->chart);
            $product->chart = $this->storeImage($request, str_slug($request->get('name')), "products/chart-images", "chart");
        }
        
        $product->name = trim($request->get('name'));
        $product->hsn_code = $request->get('hsn_code');
        $product->meta_keyword = $request->get('meta_keyword') ?: NULL;
        $product->meta_description = $request->get('meta_description') ?: NULL;
        $product->description = $request->get('description');
        $product->save();

        return redirect(route('admin.products'))->with(['success' => 'successfully update your product.']);
    }

    public function subCategory(Request $request)
    {
        return response()->json([
            'status' => true,
            'categories' => Category::active()->where('parent_id', $request->get('id'))->get(['id', 'name'])
        ]);
    }

    public function storeImage($request, $uniq_name, $path, $field_name)
    {
        $tempName = strtolower($uniq_name).'-'.uniqid().'.'.$request->file($field_name)->extension();
        $imagename = str_replace(' ', '-', $tempName);
         
        $request->file($field_name)->move(public_path($path), $imagename);

        return $imagename;
    }
}
