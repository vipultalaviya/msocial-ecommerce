<?php

namespace App\Http\Controllers\Api\V1;

use Validator;
use App\Models\Banner;
use App\Library\Helper;
use App\Models\Variation;
use App\Models\Category;
use App\Models\AppVersion;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\V1\Controller;

class CommonController extends Controller
{
    public function appVersion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            // 'user_type' => 'required|numeric|in:1',
            'version' => 'required'
        ]);

        if ($validator->fails())  {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        } else {
            if($appVersion = AppVersion::where('version', $request->get('version'))->where('type', $request->get('type'))->first()) {
                return response()->json([
                    'status' => Helper::SUCCESS_CODE,
                    'message' => 'Please Update Your App',
                    'data' => [],
                ], Helper::SUCCESS_CODE);
            } else {
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => '',
                    'data' => [],
                ], Helper::ERROR_CODE);
            }
        }
    }

    public function categories(Request $request)
    {
        $categories = Category::active();
        if($request->get('id')) {
            $categories = $categories->where('parent_id', $request->get('id'));
        } else {
            $categories = $categories->where('parent_id', NULL);
        }

        $categories = $categories->get()->map(function (Category $category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ];
        });

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'categories' => $categories
            ]
        ], Helper::SUCCESS_CODE);
    }

    public function banners(Request $request)
    {
        $banners = Banner::active()->get()->map(function (Banner $banner) {
            return [
                'id' => $banner->id,
                'name' => $banner->name,
                'image' => asset('banners/'.$banner->image)
            ];
        });

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'banners' => $banners
            ]
        ], Helper::SUCCESS_CODE);
    }

    public function products(Request $request)
    {
        // $variations = Variation::with(['product.category.parent'])->latest()->groupBy('color_id')->groupBy('product_id');
        $variations = Variation::with(['product.category.parent']);

        if($request->get('sizes')) {
            $variations = $variations->whereIn('size_id', explode(',', $request->get('sizes')));
        }

        if($request->get('colors')) {
            $variations = $variations->whereIn('color_id', explode(',', $request->get('colors')));
        }

        if($request->get('prices')) {
            $price = explode(';', $request->get('prices'));
            $from = isset($price[0]) ? ($price[0]*100) : 0; 
            $to = isset($price[1]) ? ($price[1]*100) : 100000; 

            $variations = $variations->where('price', '>=', $from)->where('price', '<=', $to);
        }

        $variations = $variations->where('qty', '>', 0)->orderBy('id', 'desc')->get()->map(function (Variation $variation) {
            $discount = $variation->discount*$variation->price/100;
            $imageData = ($variation->images) ? explode(',', $variation->images) : [];
            $images = [];
            foreach ($imageData as $img) {
                $images[] = asset('products/images/'.$img);
            }
            return [
                'variationId' => $variation->id,
                'productId' => $variation->product_id,
                'colorId' => $variation->color_id,
                'sizeId' => $variation->size_id,
                'name' => $variation->product->name,
                'price' => $variation->price,
                'qty' => $variation->qty,
                'discount' => $discount,
                'discountPercentage' => $variation->discount,
                'images' => $images
            ];
        });

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'products' => $variations
            ]
        ], Helper::SUCCESS_CODE);
    }

    public function product(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'colorId' => 'required|numeric',
            'sizeId' => 'required|numeric',
            'productId' => 'required|numeric',
            'variationId' => 'required|numeric',
        ]);

        if ($validator->fails())  {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }

        if(!$variation = Variation::with(['product.category.parent', 'size', 'color'])->where('color_id', $request->get('colorId'))->where('size_id', $request->get('sizeId'))->where('product_id', $request->get('productId'))->where('id', $request->get('variationId'))->first()) {
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => "Invalid selected product",
                'data' => [],
            ], Helper::ERROR_CODE);
        }


        $discount = $variation->discount*$variation->price/100;
        $imageData = ($variation->images) ? explode(',', $variation->images) : [];
        $images = [];
        foreach ($imageData as $img) {
            $images[] = asset('products/images/'.$img);
        }

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'product' => [
                    'variationId' => $variation->id,
                    'productId' => $variation->product_id,
                    'categoryId' => $variation->product->category->id,
                    'colorId' => $variation->color_id,
                    'sizeId' => $variation->size_id,
                    'name' => $variation->product->name,
                    'description' => $variation->product->description,
                    'categoryName' => $variation->product->category->name,
                    'sizeName' => $variation->size->name,
                    'colorName' => $variation->color->name,
                    'price' => $variation->price,
                    'qty' => $variation->qty,
                    'discount' => $discount,
                    'discountPercentage' => $variation->discount,
                    'chartImage' => asset('products/chart-images/'.$variation->product->chart),
                    'images' => $images
                ]
            ]
        ], Helper::SUCCESS_CODE);
    }
}
