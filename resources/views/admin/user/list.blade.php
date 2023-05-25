
@extends('admin.layout.main')

@section('title', 'Users')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Users</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Birth Date</th>
                    <th>Gender</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td>{{ ($user->birth_date) ? date("d-m-Y", strtotime($user->birth_date)) : "N/A" }}</td>
                            <td>@if($user->gender == 1) Boy @elseif($user->gender == 2) Girl @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $users->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
