
@extends('admin.layout.main')

@section('title', 'Category')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Category</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($categories as $key => $category)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><a href="?id={{ $category->id }}" >{{ $category->name }}</a></td>
                            <td>
                                @if($category->status == 1)
                                    <span class="text-success">Active </span> 
                                @else 
                                    <span class="text-danger"> In-active </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.category.edit',$category->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $categories->appends(['search' => request('search'), 'id' => request('id')])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
