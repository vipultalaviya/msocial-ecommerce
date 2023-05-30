
@extends('admin.layout.main')

@section('title', 'Offers')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Offers</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <th>Offer Code</th>
                    <th>Discount(%)</th>
                    @if(false)
                        <th>Amount</th>
                        <th>Amount Limit</th>
                    @endif
                    <th>Start Date</th>
                    <th>End date</th>
                    <th>Uses</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($offers as $key => $offer)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $offer->name }}</td>
                            <td>{{ $offer->code }}</td>
                            <td>{{ $offer->discount }}</td>
                            @if(false)
                                <td>{{ $offer->amount }}</td>
                                <td>{{ $offer->amount_limit }}</td>
                            @endif
                            <td>{{ date("d-m-Y", strtotime($offer->start_date)) }}</td>
                            <td>{{ date("d-m-Y", strtotime($offer->end_date)) }}</td>
                            <td>
                                @if($offer->use_time == 1)
                                    <span class="text-success">Multi Time</span> 
                                @else 
                                    <span class="text-danger"> Single Time </span>
                                @endif
                            </td>
                            <td>
                                @if($offer->status == 1)
                                    <span class="text-success">Active </span> 
                                @else 
                                    <span class="text-danger"> In-active </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.offer.edit',$offer->id) }}" title="Edit"><i class="bx bx-pencil"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $offers->appends(['search' => request('search'), 'id' => request('id')])->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
