
@extends('admin.layout.main')

@section('title', 'Update Size')

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Update Size</h4>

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
            <form action="{{ route('admin.size.update', $size->id) }}" method='post' enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Size Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" name="size" id="size" placeholder="Enter Size name.." autocomplete="off" value="{{ $size->name ?: old('size') }}">
                        @if ($errors->has('size'))
                            <span class="text-danger">{{ $errors->first('size') }}</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Status</label>
                    <div class="col-sm-10">
                        <label class="radio-inline">
                            <input type="radio" @if($size->status == '1') checked
                                   @endif name="status" class="styled"
                                   value="1">
                            Active
                        </label>

                        <label class="radio-inline">
                            <input type="radio" name="status" value="2"
                                   @if($size->status == '2') checked
                                   @endif class="styled">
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
<script>
    $(document).ready(function(){
        $('#price').keypress(function(e){        
            var charCode = (e.which) ? e.which : event.keyCode    
            if (String.fromCharCode(charCode).match(/[^0-9]/g))    
                return false; 
        });
    });
</script>
@endsection
