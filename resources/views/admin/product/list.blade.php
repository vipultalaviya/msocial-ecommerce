
@extends('admin.layout.main')

@section('title', 'Prodcuts')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Prodcuts</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <th>HSN Code</th>
                    <th>Add Variation</th>
                    <th>View Variation</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($products as $key => $product)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->hsn_code or '-' }}</td>
                            <td><a href="{{ route('admin.product.variationInsert', $product->id) }}" class="btn btn-info btn-sm"><i class="bx bx-plus"></i> </a></td>
                            <td><a href="{{ route('admin.product.variations', $product->id) }}" class="btn btn-info btn-sm"><i class="bx bx-list-ol"></i> </a></td>
                            <td>
                                @if($product->status == 1)
                                    <span class="text-success">Active </span> 
                                @else 
                                    <span class="text-danger"> In-active </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.product.edit',$product->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $products->appends(['search' => request('search'), 'id' => request('id')])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
