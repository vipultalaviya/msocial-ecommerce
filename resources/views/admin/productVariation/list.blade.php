
@extends('admin.layout.main')

@section('title', 'Product Variations')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Product Variations</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Product</th>
                    <th>Color</th>
                    <th>Size</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Qty</th>
                    <th>Discount(%)</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($variations as $key => $variation)
                        <tr>
                            <td>{{ (($key+1) + (request('page') ? (request('page') ==1) ? 0 : (request('page') * 5)  : 0)) }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $variation->color->name }}</td>
                            <td>{{ $variation->size->name }}</td>
                            <td>{{ $variation->purchase_price }}</td>
                            <td>{{ $variation->price }}</td>
                            <td>{{ $variation->qty }}</td>
                            <td>{{ $variation->discount }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.product.variationEdit',$variation->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $variations->appends([
                    'search' => request('search'),
                    'category' => request('category'),
                ])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
