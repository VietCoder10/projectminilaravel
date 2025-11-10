@extends('layouts.home')
@section('content')

{{-- -------------------------- Thêm ------------------------------------ --}}
<div class="d-flex justify-content-between align-items-center mb-3" style="margin-left: 10px; margin-top: 30px;">
    <!-- Nút thêm sinh viên -->
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary" tabindex="1" role="button">
        Add a new orders
    </a>

    <!---------------------------Tìm kiếm bên phải -------------------------->
    <form   action="{{ route('admin.orders.index') }}" method="GET" class="d-flex" 
            style="gap: 10px; width: auto; height: 50px; margin-right: 10px; margin-top:10px;">
    <input type="text" name="keyword" class="form-control" 
           placeholder="Tìm kiếm sinh viên..." 
           value="{{ request('keyword') }}">
    <button type="submit" class="btn btn-secondary" style="margin: auto">Tìm kiếm</button>
    </form>

</div>


{{-- -------------------------- Bảng nội dung ------------------------------------ --}}
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark text-center">
        <tr>
            <th scope="col">Number</th>
            <th scope="col">Order Name</th>
            <th scope="col">Order Date</th>
            <th scope="col">Total</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $index => $order)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>
                <a href="{{ route('admin.orders.show',['order'=>$order->order_id])}}" class="fw-bold text-decoration-none">
                    {{ $order->order_name }}
                </a>
            </td>
            <td>{{ $order->order_date }}</td>
            <td>{{ $order->total }}</td>
            <td class="btn btn-sm btn-warning me-1" style="background-color: #b9b9c1; margin: 10px;
            ">
                {{ $order->status }}
            </td>
        @endforeach
        {{-- <!-- Hiển thị link phân trang --> --}}
        {{-- <div class="d-flex justify-content-center mt-3">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
   --}}
    </tbody>
</table>

@endsection
