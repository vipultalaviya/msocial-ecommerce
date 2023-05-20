
@extends('admin.layout.main')

@section('title', 'Update Color')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/spectrum.min.css')}}" />
@endsection

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Update Color</h4>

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
            <form action="{{ route('admin.color.update', $color->id) }}" method='post' enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Color Picker</label>
                    <div class="col-sm-10">
                        <input type="text" name="code" id="colorPicker" class="form-control colorpicker-flat-full" data-preferred-format="hex" value="{{ $color->code }}">
                        <input type="hidden" name="color" id="cname" value="{{ $color->name }}">
                        @if ($errors->has('code'))
                            <span class="text-danger">{{ $errors->first('code') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Status</label>
                    <div class="col-sm-10">
                        <label class="radio-inline">
                            <input type="radio" name="status" class="styled" value="1" @if($color->status == 1) checked @endif>
                            Active
                        </label>

                        <label class="radio-inline">
                            <input type="radio" name="status" value="2" class="styled" @if($color->status == '2') checked @endif>
                            In-Active
                        </label>
                        @if($errors->get('status'))
                            @foreach($errors->get('status') as $error)
                                <span class="text-danger">{{$error}}</span>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="row justify-content-end">
                    <div class="col-sm-10">
                        <button type="submit" class="btn btn-primary">Update</button>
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
<script type="text/javascript" src="{{ asset('/admin/js/ntc.js')}}"></script>
<script type="text/javascript" src="{{ asset('/admin/js/spectrum.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $("#colorPicker").spectrum({
            color: "#785521",
            showAlpha: true,
            move: function (color) {
                var color_match = ntc.name(color.toHexString());
                name = color_match[1];
                $('#cname').val(name);
            },
        });
    });
</script>
@endsection