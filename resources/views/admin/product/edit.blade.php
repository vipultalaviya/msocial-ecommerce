
@extends('admin.layout.main')

@section('title', 'Update Product')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Update Product</h4>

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
                <form action="{{ route('admin.product.update', ['id' => $product->id]) }}" method='post' enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3 pCateDiv">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Category: <button type="button" class="btn btn-sm btn-info changeCategory">Change</button></label>
                        <div class="col-sm-10">
                            <select data-placeholder="Select Category" class="form-control">
                                <option selected="" disabled="">{{ $product->category->name }}</option>
                            </select>
                        </div>
                    </div>

                    <span class="categoryDiv" style="display: none;">
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Main Category</label>
                            <div class="col-sm-10">
                                <select data-placeholder="Select a type..."
                                    class="select-results-color form-control category" name="categoryId">
                                    <option value="">-- Select Main Category --</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" >{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('categoryId'))
                                    <span class="text-danger">{{ $errors->first('categoryId') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="subCategoryDiv"></div>
                    </span>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Product Name</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Product name.." autocomplete="off" value="{{ $product->name ?: old('name') }}">
                            @if ($errors->has('name'))
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Meta Keyword</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" name="meta_keyword" id="meta_keyword" placeholder="Enter Meta Keyword.." autocomplete="off" value="{{ $product->meta_keyword ?: old('meta_keyword') }}">
                            @if ($errors->has('meta_keyword'))
                                <span class="text-danger">{{ $errors->first('meta_keyword') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Meta Description</label>
                        <div class="col-sm-10">
                            <textarea name="meta_description" class="form-control required" required placeholder="Enter Meta Description">{{ $product->meta_description ?: old('meta_description') }}</textarea>
                            @if ($errors->has('meta_description'))
                                <span class="text-danger">{{ $errors->first('meta_description') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Description</label>
                        <div class="col-sm-10">
                            <textarea name="description" id="editor" rows="4" cols="4" class="form-control required" data-placeholder="Enter Product Details" required>{{ $product->description ?: old('description') }}</textarea>
                            @if ($errors->has('description'))
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Chart</label>
                        <div class="col-sm-10">
                            <input type="file" name="chart" class="form-control" accept=".jpeg, .jpg, .png">
                            <span><b>Note:</b> 1098 X 500 Image Upload.</span>
                            <span class="help-block">Accepted formats: jpeg, jpg, png. Max file size 2Mb</span>
                            @foreach($errors->get('chart') as $error)
                                <span style="color: red;">{{$error}}</span>
                            @endforeach
                        </div>
                    </div>                    

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Product HSN Code</label>
                        <div class="col-sm-10">
                            <input type="text" name="hsn_code" placeholder="Enter HSN Code" class="form-control required" required value="{{ $product->hsn_code ?: old('hsn_code') }}" autocomplete="off">
                            @if ($errors->has('hsn_code'))
                                <span class="text-danger">{{ $errors->first('hsn_code') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{url()->previous()}}" class="btn btn-danger">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script type="text/javascript">
    $('body').on('change', '.category', function () {
        var id = $(this).val();
        if (id) {
            $.ajax({
                type: 'POST',
                url: '{{ route('api.subCategory') }}',
                data: {'id': id, '_token': "{{ csrf_token() }}"},
                success: function (data) {
                    $("#subCategory").empty();
                    if (data.status) {
                        if(data.categories.length > 0) {
                            $(".subCategoryDiv").show();
                            var categories = '<option value="">-- Select SubCategory --</option>';
                            $.each(data.categories, function (key, value) {
                                categories +='<option value="' + value['id'] + '">' + value['name'] + '</option>';
                            });
                            $(".subCategoryDiv").html('<div class="row mb-3"><label class="col-sm-2 col-form-label" for="basic-default-name">Sub Category</label><div class="col-sm-10"><select name="categoryId"  class="form-control category subCategory">'+categories+'</select></div></div>');
                        }
                    } else {
                        $(".subCategory").empty();
                        $(".subCategoryDiv").hide();
                    }
                }
            });
        }
    });

    $("body").on("click", ".changeCategory", function() {
        $(".pCateDiv").hide();
        $(".categoryDiv").show();
    });
</script>
@endsection