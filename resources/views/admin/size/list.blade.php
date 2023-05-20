
@extends('admin.layout.main')

@section('title', 'Size')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Size</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Size</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($sizes as $key => $size)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $size->name }}</td>
                            <td>
                                @if($size->status == 1)
                                    <span class="text-success">Active </span> 
                                @else 
                                    <span class="text-danger"> In-active </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.size.edit',$size->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $sizes->appends(['search' => request('search'), 'id' => request('id')])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
