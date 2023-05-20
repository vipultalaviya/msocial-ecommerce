
@extends('admin.layout.main')

@section('title', 'Add Size')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Add Size</h4>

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
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action='{{ route("admin.size.create") }}' method='post' enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Size Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="size" id="size" placeholder="Enter size name.." autocomplete="off" value="{{ old('size') }}">
                        @if ($errors->has('size'))
                            <span class="text-danger">{{ $errors->first('size') }}</span>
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