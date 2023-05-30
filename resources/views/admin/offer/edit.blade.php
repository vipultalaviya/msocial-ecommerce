
@extends('admin.layout.main')

@section('title', 'Update Offer')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Update Offer</h4>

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
            <form action="{{ route('admin.offer.update', ['id' => $offer->id]) }}" method='post' enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Offer Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter offer name.." autocomplete="off" value="{{ $offer->name ?: old('name') }}" required>
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Offer Code</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="code" id="code" placeholder="Enter offer code.." autocomplete="off" value="{{ $offer->code ?: old('code') }}" required>
                        @if ($errors->has('code'))
                            <span class="text-danger">{{ $errors->first('code') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Discount(%)</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="discount" id="discount" placeholder="Enter Offer In percentage.." autocomplete="off" value="{{ $offer->discount ?: old('discount') }}" required>
                        @if ($errors->has('discount'))
                            <span class="text-danger">{{ $errors->first('discount') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Start Date</label>
                    <div class="col-sm-3">
                        <input type="date" class="form-control" name="start_date" id="start_date" placeholder="Enter the Offer Start Date." autocomplete="off" value="{{ $offer->start_date ?: old('start_date') }}" required min="{{date('Y-m-d', strtotime($offer->start_date))}}">
                        @if ($errors->has('start_date'))
                            <span class="text-danger">{{ $errors->first('start_date') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">End Date</label>
                    <div class="col-sm-3">
                        <input type="date" class="form-control" name="end_date" id="end_date" placeholder="Enter the Offer End Date." autocomplete="off" value="{{ $offer->end_date ?: old('end_date') }}" required min="{{date('Y-m-d', strtotime($offer->end_date))}}">
                        @if ($errors->has('end_date'))
                            <span class="text-danger">{{ $errors->first('end_date') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Description</label>
                    <div class="col-sm-10">
                        <textarea name="description" id="description" rows="4" cols="4" class="form-control ckeditor" data-placeholder="Enter Description">{{ $offer->description ?: old('description') }}</textarea>
                        @if ($errors->has('description'))
                            <span class="text-danger">{{ $errors->first('description') }}</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Image</label>
                    <div class="col-sm-10">
                        <input type="file" name="image" class="form-control" accept=".jpg, .jpeg, .png">
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">&nbsp;</label>
                    <div class="col-sm-10">
                        Offer Use Single Time &nbsp; <input type="radio" name="use_time" value="2" class="cursor-pointer" {{ ($offer->use_time == 2) ? 'checked' : ''}}><br>
                        Offer Use Multiple Time &nbsp; <input type="radio" name="use_time" value="1" class="cursor-pointer" {{ ($offer->use_time == 1) ? 'checked' : ''}}>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Status</label>
                    <div class="col-sm-10">
                        <label class="radio-inline">
                            <input type="radio" @if($offer->status == '1') checked
                                   @endif name="status" class="styled" value="1">
                            Active
                        </label>

                        <label class="radio-inline">
                            <input type="radio" name="status" value="2"
                                   @if($offer->status == '2') checked @endif class="styled">
                            In-Active
                        </label>
                        @if($errors->get('status'))
                            @foreach($errors->get('status') as $error)
                                <span class="text-danger">{{$error}}</span>
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="row justify-content-end mt-3">
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{url()->previous()}}" class="btn btn-danger">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
        @if($offer->image)
            <p><br></p>
            <ul style="list-style: none;">
                <li style="float: left;"><img style="margin-left: 20px;width: 150px;" src="{{ asset('offerImages/'.$offer->image) }}"></li>
            </ul>
        @endif
        </div>
    </div>
</div>
@endsection
@section('js')
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@endsection