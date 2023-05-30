<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Validator;
use Exception;
use App\Models\Cart;
use App\Library\Helper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Api\V1\Controller;

class CartController extends Controller
{
    public function cartCount(Request $request)
    {
        $user = $this->user;
        
        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'cartCount' => $user->carts()->count()
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function carts(Request $request)
    {
        $user = $this->user;
        
        $carts = $user->carts->map(function(Cart $cart) {
            $discount = $cart->variation->discount*$cart->variation->price/100;
            $imageData = ($cart->variation->images) ? explode(',', $cart->variation->images) : [];
            $images = [];
            foreach ($imageData as $img) {
                $images[] = asset('products/images/'.$img);
            }

            return [
                'id' => $cart->id,
                'qty' => $cart->qty,
                'price' => $cart->variation->price,
                'discount' => $discount,
                'discountPercentage' => $cart->variation->discount,
                'name' => $cart->product->name,
                'colorName' => $cart->color->name,
                'sizeName' => $cart->size->name,
                'images' => $images
            ];
        });
        
        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'carts' => $carts
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function cartAddOrUpdate(Request $request)
    {
        $user = $this->user;
        $validator = Validator::make($request->all(), [
            'colorId' => 'required|numeric',
            'sizeId' => 'required|numeric',
            'productId' => 'required|numeric',
            'variationId' => 'required|numeric',
            'qty' => 'required|numeric|min:1',
        ]);

        if ($validator->fails())  {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }

        $cart = Cart::where('user_id', $user->id)->where('product_id', $request->get('productId'))->where('color_id', $request->get('colorId'))->where('size_id', $request->get('sizeId'))->where('variation_id', $request->get('variationId'))->first();
        
        if(!$cart) {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $request->get('productId'),
                'color_id' => $request->get('colorId'),
                'size_id' => $request->get('sizeId'),
                'variation_id' => $request->get('variationId'),
                'qty' => $request->get('qty'),
            ]);

            return response()->json([
                'status' => Helper::CREATE_CODE,
                'message' => 'Successfully added to cart.',
                'data' => [],
            ], Helper::CREATE_CODE);
        } else {
            $cart->qty = $request->get('qty');
            $cart->save();

            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Cart has been updated successfully.',
                'data' => []
            ], Helper::SUCCESS_CODE);
        }
    }

    public function delete(Request $request)
    {
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'id'=> 'required|numeric',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            if(!$cart = $this->user->carts()->where('id', $request->get('id'))->first()) {
                return response()->json([
                    'status' => Helper::NOTFOUND,
                    'message' => "Invalid Selected id.",
                    'data' => [],
                ], Helper::NOTFOUND);   
            }

            $cart->delete();

            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Product has deleted successfully.',
                'data' => []
            ], Helper::SUCCESS_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }
}
