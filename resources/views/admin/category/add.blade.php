
@extends('admin.layout.main')

@section('title', 'Add Category')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Add Category</h4>

<div class="row">
    <div class="col-xxl">
        <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <!-- <h5 class="mb-0">Basic Layout</h5>
            <small class="text-muted float-end">Default label</small> -->
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> There were some problems with your input.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action='{{ route("admin.category.create") }}' method='post' enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Main Category</label>
                    <div class="col-sm-10">
                        <select data-placeholder="Select a type..."
                            class="select-results-color form-control category" name="parent_id">
                            <option value="">-- Select Main Category --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('parent_id'))
                            <span class="text-danger">{{ $errors->first('parent_id') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Category Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter category name.." autocomplete="off" value="{{ old('name') }}">
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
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