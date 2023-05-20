<?php

namespace App\Http\Controllers\Api\V1;

use Validator;
use App\Models\Banner;
use App\Library\Helper;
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
}
