@extends('layouts.home')
@section('content')

    <div class="container mt-5">
        <div class="row g-4">
            <!-- -------------------------- Bên trái: Danh sách sản phẩm -------------------------- -->
            <div class="col-md-6">
                <h3 class="mb-3 text-primary fw-bold">🛒 Products</h3>
                <div class="card shadow-sm p-3" style="height: 600px; overflow-y: auto; scrollbar-width: thin;">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark text-center sticky-top" style="top: 0; z-index: 10;">
                            <tr>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Acction</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr class="text-center align-middle">
                                    <td>
                                        <img src="{{ asset('images/' . $product->image_path) }}" alt="{{ $product->nameprd }}"
                                            class="rounded shadow-sm border"
                                            style="width: 70px; height: 70px; object-fit: cover;">
                                    </td>
                                    <td class="fw-semibold">{{ $product->nameprd }}</td>
                                    <td class="text-success fw-bold">{{ number_format($product->price, 0, ',', '.') }}₫</td>
                                    <td>
                                        <form action="{{ route('admin.orderitems.store') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="order_id" value="{{ $order->order_id }}">
                                            <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <input type="hidden" name="price" value="{{ $product->price }}">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">➕ Add</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- -------------------------- Bên phải: Chi tiết đơn hàng -------------------------- -->
            <div class="col-md-6">
                <h3 class="mb-3 text-primary fw-bold">📦 Order Details</h3>
                <div class="card shadow-sm p-3">
                    <div class="mb-3">
                        <p><strong>Order:</strong> {{ $order->order_name }}</p>
                        <p><strong>Date:</strong> {{ $order->order_date }}</p>
                    </div>
                    <form action="{{ route('admin.orders.update', $order->order_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="total" value="{{ $orderitem->sum(fn($i) => $i->quantity * $i->price) }}">
                        <button type="submit" class="btn btn-primary" style="background-color: #e6966e">Update</button>
                    </form>
                    <!-- Thanh cuộn cho bảng orderitem -->
                    <div style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark text-center sticky-top" style="top: 0; z-index: 10;">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderitem as $item)
                                    <tr class="text-center">
                                        <td>{{ $item->products->nameprd ?? '—' }}</td>
                                        <td>
                                            <form action="{{ route('admin.orderitems.update', $item->orderitem_id) }}"
                                                method="POST" class="d-flex justify-content-center align-items-center">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" name="action" value="decrease"
                                                    class="btn btn-sm btn-outline-secondary p-1">-</button>
                                                <input type="text" name="quantity" value="{{ $item->quantity }}"
                                                    class="form-control text-center mx-1" style="width: 40px; padding: 2px;">
                                                <button type="submit" name="action" value="increase"
                                                    class="btn btn-sm btn-outline-success p-1">+</button>
                                            </form>
                                        </td>

                                        <td>{{ number_format($item->price, 0, ',', '.') }}₫</td>
                                        <td class="text-danger fw-bold">
                                            {{ number_format($item->quantity * $item->price, 0, ',', '.') }}₫
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.orderitems.destroy', $item->orderitem_id) }}"
                                                method="post" style="display:inline;"
                                                onsubmit="return confirm('Bạn có chắc chắn muốn xóa không');">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end mt-3">
                        <h5 class="fw-bold">Total:
                            <span name="total" class="text-danger">
                                {{ number_format($orderitem->sum(fn($i) => $i->quantity * $i->price), 0, ',', '.') }}₫
                            </span>
                        </h5>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection