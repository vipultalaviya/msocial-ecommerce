
@extends('admin.layout.main')

@section('title', 'Banner Add')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Banner Add</h4>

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
                <form action='{{ route("admin.banner.create") }}' method='post' enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Banner Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control"  placeholder="Enter Banner Name" autocomplete="off" required>
                            @if ($errors->has('name'))
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3 d-none">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">URL</label>
                        <div class="col-sm-10">
                            <input type="url" name="url" value="{{ old('url') }}" class="form-control"  placeholder="Enter Banner URL" autocomplete="off">
                            @if ($errors->has('url'))
                                <span class="text-danger">{{ $errors->first('url') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Image</label>
                        <div class="col-sm-10">
                            <input type="file" name="image" class="form-control" accept=".jpeg, .jpg, .png, .gif">
                            @if($errors->get('image'))
                                @foreach($errors->get('image') as $error)
                                    <span class="text-danger">{{$error}}</span>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3 d-none">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Description</label>
                        <div class="col-sm-10">
                            <textarea name="description" class="form-control" rows="5">{{ old('description') }}</textarea>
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