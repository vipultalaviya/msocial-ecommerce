<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.banner.list', [
            'banners' => Banner::paginate(10),
        ]);
    }

    public function add()
    {
        return view('admin.banner.add');
    }

    public function create(Request $request)
    {
        $file = $request->file('image');
        $this->validate($request, [
            'name' => 'required',
            // 'url' => 'required|url',
            'image' => 'required|image',
            // 'status' => 'required|numeric',
        ]);

        Banner::create([
            'name' => $request->get('name'),
            // 'url' => $request->get('url'),
            'image' => $this->storeImage($request, str_slug($request->get('name')), "banners", "image"),
            // 'description' => $request->get('description'),
        ]);

        return redirect(route('admin.banners'))->with('success', 'Banner has been inserted successfully.');
    }

    public function edit($id)
    {
        if (!$banner = Banner::find($id)) {
            return redirect()->back()->with('error', 'Something went wrong, Please try again.');
        }

        return view('admin.banner.edit', [
            'banner' => $banner
        ]);
    }

    public function update(Request $request, $id)
    {
        if (!$banner = Banner::find($id)) {
            return redirect()->back()->with('error', 'Something went wrong, Please try again.');
        }

        $this->validate($request, [
            'name' => 'required',
            'image' => 'nullable|image',
            // 'url' => 'required|url',
            'status' => 'required|numeric',
        ]);

        if ($request->file('image')) {
            unset($banner->image);
            $banner->image = $this->storeImage($request, str_slug($request->get('name')), "banners", "image");
        }
        $banner->name = $request->get('name');
        $banner->url = $request->get('url');
        $banner->description = $request->get('description');
        $banner->status = $request->get('status');
        $banner->save();
        
        return redirect(route('admin.banners'))->with('success', 'Banners has been updated successfully.');
    }

    public function delete(Request $request, $id)
    {
        Banner::find($id)->delete();
        return redirect(route('admin.banners'));
    }

    public function storeImage($request, $uniq_name, $path, $field_name)
    {
        $tempName = strtolower($uniq_name).'-'.uniqid().'.'.$request->file($field_name)->extension();
        $imagename = str_replace(' ', '-', $tempName);
         
        $request->file($field_name)->move(public_path($path), $imagename);

        return $imagename;
    }
}
