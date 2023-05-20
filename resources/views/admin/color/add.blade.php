
@extends('admin.layout.main')

@section('title', 'Add Color')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('/admin/assets/css/spectrum.min.css')}}" />
<!-- <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.0/spectrum.min.css" /> -->
@endsection
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Add Color</h4>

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
                <form action='{{ route("admin.color.create") }}' method='post' enctype="multipart/form-data">
                    @csrf
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="basic-default-name">Color Picker</label>
                        <div class="col-sm-10">
                            <input type="text" name="code" id="colorPicker" class="form-control colorpicker-flat-full" data-preferred-format="hex" value="#45818e">
                            <input type="hidden" name="color" id="cname" value="">
                            @if ($errors->has('code'))
                                <span class="text-danger">{{ $errors->first('code') }}</span>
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
<script type="text/javascript" src="{{ asset('/admin/js/ntc.js')}}"></script>
<script type="text/javascript" src="{{ asset('/admin/js/spectrum.min.js')}}"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.0/spectrum.min.js"></script> -->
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