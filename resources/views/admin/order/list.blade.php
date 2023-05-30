
@extends('admin.layout.main')

@section('title', 'Orders')
@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span>Orders</h4>

<div class="row">
    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
            <thead>
                <tr>
                    <th>Order Id</th>
                    <th>Order Date</th>
                    <th>User Name</th>
                    <th>Total (Rs.)</th>
                    <th>Discount (%)</th>
                    <th>Discount Amount(RS.)</th>
                    <th>Cart Amount (Rs.)</th>
                    <th>Payment Mode</th>
                    <th>Payment Status</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($orders as $key => $order)
                        <tr>
                            <td><a href="{{ route('admin.orderDetail', ['id' => $order->id]) }}">{{ $order->orderId() }}</a></td>
                            <td>{{ date("d-m-Y", strtotime($order->created_at)) }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->total }}</td>
                            <td>{{ $order->discount }}</td>
                            <td>{{ $order->discount_amount }}</td>
                            <td>{{ $order->cart_amount }}</td>
                            <td>{{ \App\Library\Helper::paymentMode($order->payment_mode) }}</td>
                            <td>
                                @if($order->payment_status == 1)
                                    <span class="text-danger">No</span>
                                @else
                                    <span class="text-success">Yes</span>
                                @endif
                            </td>
                            @if($order->status == 1 || $order->status == 2)
                                <td><span class="text-default">{{ \App\Library\Helper::orderStatus($order->status) }}</span></td>
                            @elseif($order->status == 3 || $order->status == 6)
                                <td><span class="text-success">{{ \App\Library\Helper::orderStatus($order->status) }}</span></td>
                            @elseif($order->status == 4 || $order->status == 5 || $order->status == 7)
                                <td><span class="text-info">{{ \App\Library\Helper::orderStatus($order->status) }}</span></td>
                            @elseif($order->status == 8)
                                <td><span class="text-danger">{{ \App\Library\Helper::orderStatus($order->status) }}</span></td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pull-right">
                {!! $orders->render() !!}
            </div>
        </div>
    </div>
</div>
@endsection
