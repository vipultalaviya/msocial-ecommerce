
@extends('admin.layout.main')

@section('title', 'Product Variation add')

@section('css')
<link rel="stylesheet" href="{{ asset('/admin/assets/select2/select2.min.css') }}" />
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Product Variation add</h4>

<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.product.variationUpdate', ['id' => $variation->id]) }}" method='post' enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Product</label>
                        <div class="col-sm-10">
                            <select data-placeholder="Select a Product..."
                                class="select-results-color form-control product" name="productId" required>
                                <option value="">-- Choose a Product --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ $product->id == $variation->product_id ? 'selected' : '' }}>{{ $product->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('productId'))
                                <span class="text-danger">{{ $errors->first('productId') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Color</label>
                        <div class="col-sm-10">
                            <select data-placeholder="Select a type..."
                                class="select-results-color form-control color" name="colorId" required>
                                <option value="">-- Choose a Color --</option>
                                @foreach($colors as $color)
                                    <option value="{{ $color->id }}" style="background-color: {{ $color->code }}" {{ $color->id == $variation->color_id ? 'selected' : '' }}>{{ $color->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('colorId'))
                                <span class="text-danger">{{ $errors->first('colorId') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Size</label>
                        <div class="col-sm-10">
                            <select data-placeholder="Select a size..."
                                class="select-results-color form-control size" name="sizeId"  required>
                                <option value="">-- Choose a Size --</option>
                                @foreach($sizes as $size)
                                    <option value="{{ $size->id }}" {{ $size->id == $variation->size_id ? 'selected' : '' }}>{{ $size->name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('colorId'))
                                <span class="text-danger">{{ $errors->first('colorId') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Purchase Price</label>
                        <div class="col-sm-10">
                            <input type="number" name="purchase_price" placeholder="Enter Product Purchase Price" class="form-control" required pattern="[0-9]" min="0" required value="{{ $variation->purchase_price ?: old('purchase_price') }}" autocomplete="off">
                            @if ($errors->has('purchase_price'))
                                <span class="text-danger">{{ $errors->first('purchase_price') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Selling Price</label>
                        <div class="col-sm-10">
                            <input type="number" name="price" placeholder="Enter Product Selling Price" class="form-control" required pattern="[0-9]" min="0" value="{{ $variation->price ?: old('price') }}" required>
                            @if ($errors->has('price'))
                                <span class="text-danger">{{ $errors->first('price') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Quantity</label>
                        <div class="col-sm-10">
                            <input type="number" name="qty" placeholder="Enter Quantity" class="form-control" required pattern="[0-9]" min="0" value="{{ $variation->qty ?: old('qty') }}">
                            @if ($errors->has('qty'))
                                <span class="text-danger">{{ $errors->first('qty') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Discount(%)</label>
                        <div class="col-sm-10">
                            <input type="number" name="discount" placeholder="Enter Discount" class="form-control" required pattern="[0-9]" min="0" value="{{ $variation->discount ?: old('discount') }}">
                            @if ($errors->has('discount'))
                                <span class="text-danger">{{ $errors->first('discount') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Image</label>
                        <div class="col-sm-10">
                            <input type="file" name="images[]" class="form-control" accept=".jpeg, .jpg, .png" multiple>
                            <!-- <span><b>Note:</b> 306 X 400 Image Upload.</span> -->
                            <span class="help-block">Accepted formats: jpeg, jpg, png. Max file size 2Mb</span>
                        </div>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{url()->previous()}}" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>

                <p><br></p>
                <ul style="list-style: none;">
                    @foreach($images as $image)
                    <li style="float: left;"><img style="margin-left: 20px;width: 100px;" src="{{ asset('products/images/'.$image) }}"></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script src="{{ asset('/admin/assets/select2/select2.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.size').select2({
            placeholder: 'Select a Size'
        });
        $('.product').select2({
            placeholder: 'Select a product'
        });
    });
</script>
@endsection