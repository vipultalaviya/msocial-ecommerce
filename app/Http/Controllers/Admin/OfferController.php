<?php

namespace App\Http\Controllers\Admin;

use App\Models\Offer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OfferController extends Controller
{

    public function index(Request $request)
    {
        return view('admin.offer.list',[
            'offers' => Offer::latest()->paginate(10)
        ]);
    }

    public function add()
    {
        return view('admin.offer.add');
    }

    public function create(Request $request)
    {
        if(($request->get('discount') =="" || $request->get('discount') == 0)) {
            return redirect()->back()->withInput()->with(['error' => 'Please Add Discount']);
        }

        if($request->discount > 99){
            return redirect(route('admin.offers'))->with('error', 'Discount should under 99%.');
        }

        $this->validate($request, [
            'name' => 'required',
            'code' => 'required|unique:offers,code',
            'discount'      => 'nullable|numeric|min:0',
            // 'amount'      => 'nullable|numeric|min:0',
            // 'amount_limit'  => 'required|numeric|min:0',
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date'
        ]);

        $image = NULL;
        if($request->file('image')) {
            $tempName = strtolower(str_slug($request->get('name'))).'-'.uniqid().'.'.$request->file('image')->extension();
            $imagename = str_replace(' ', '-', $tempName);
            $request->file('image')->move(public_path("offerImages"), $imagename);
            $image = $imagename;
        }

        $offer = Offer::create([
            'name' => $request->get('name'),
            'code' => $request->get('code'),
            'discount' => $request->get('discount'),
            // 'amount'       => trim(($request->get('amount') ?: 0)),
            // 'amount_limit' => $request->get('amount_limit'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'use_time'  => ($request->get('use_time') == 2 ? $request->get('use_time') : 1),
            'image' => $image,
            'description' => $request->get('description') ?: NULL,
        ]);

        return redirect(route('admin.offers'))->with('success', 'Offer has been inserted successfully.');
    }

    public function edit($id)
    {
        if (!$offer = Offer::find($id)) {
            return redirect()->back()->with('error', 'Something went wrong, Please try again.');
        }

        return view('admin.offer.edit', ['offer' => $offer]);
    }

    public function update(Request $request, $id)
    {
        if (!$offer = Offer::find($id)) {
            return redirect()->back()->with('error', 'Something went wrong, Please try again.');
        }

        if(($request->get('discount') =="" || $request->get('discount') == 0)) {
            return redirect()->back()->withInput()->with(['error' => 'Please Add Discount']);
        }

        if($request->discount > 99){
            return redirect(route('admin.offers'))->with('error', 'Discount should under 99%.');
        }

        $this->validate($request, [
            'name' => 'required',
            'code' => 'required|unique:offers,code,'.$id,
            'discount' => 'required|numeric',
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|numeric',
        ]);

        if($request->file('image')) {
            $tempName = strtolower(str_slug($request->get('name'))).'-'.uniqid().'.'.$request->file('image')->extension();
            $imagename = str_replace(' ', '-', $tempName);
            $request->file('image')->move(public_path("offerImages"), $imagename);
            $offer->image = $imagename;
        }

        $offer->name = $request->get('name');
        $offer->code = $request->get('code');
        $offer->discount = $request->get('discount');
        $offer->use_time  = ($request->get('use_time') == 2 ? $request->get('use_time') : 1);
        $offer->start_date = $request->get('start_date');
        $offer->end_date = $request->get('end_date');
        $offer->description = $request->get('description') ?: NULL;
        $offer->status = $request->get('status');
        $offer->save();

        return redirect(route('admin.offers'))->with('success', 'Offer has been updated successfully.');

    }

    public function delete(Request $request, $id)
    {
        Offer::find($id)->delete();
        return redirect(route('admin.offers'))->with('success', 'Offer has been removed successfully.');

    }
}