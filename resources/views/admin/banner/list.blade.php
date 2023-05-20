
@extends('admin.layout.main')

@section('title', 'Banners')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Banners</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <!-- <th>URL</th> -->
                    <th>Image</th>
                    <!-- <th>Description</th> -->
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($banners as $key => $banner)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $banner->name }}</td>
                            <!-- <td>{{ $banner->url }}</td> -->
                            <td>
                                @if($banner->image)
                                    <img src="{{ asset('banners/'.$banner->image) }}" style="max-height: 80px; max-width: 150px">
                                @else
                                    N/A
                                @endif
                            </td>
                            <!-- <td>{{ $banner->description ?: 'N/A' }}</td> -->
                            <td>
                                @if($banner->status == 1)
                                    <span class="text-success">Active </span> 
                                @else 
                                    <span class="text-danger"> In-active </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.banner.edit',$banner->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $banners->appends(['search' => request('search'), 'id' => request('id')])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
