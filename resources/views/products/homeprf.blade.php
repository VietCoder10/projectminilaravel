@extends('layouts.home')
@section('content')

{{-- -------------------------- Thêm / Menu / Tìm kiếm ------------------------------------ --}}
<div class="d-flex justify-content-between align-items-center mb-3" style="margin-left: 10px; margin-top: 30px;">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add a new product</a>

    {{-- Form tìm kiếm --}}
    <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex" style="gap:10px;">
        <input type="text" name="keyword" class="form-control" 
               placeholder="Tìm kiếm sản phẩm" value="{{ request('keyword') }}">
        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
        <button type="submit" class="btn btn-secondary">Tìm kiếm</button>
    </form>
</div>

{{-- Menu danh mục --}}
<div class="mb-3" style="margin-left: 10px;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary {{ request('category_id') ? '' : 'active' }}">
        Tất cả
    </a>
    @foreach($categories as $category)
        <a href="{{ route('admin.products.index',
                    ['category_id' => $category->category_id]) }}" 
        class="btn btn-sm btn-outline-primary {{ request('category_id') == $category->category_id ? 'active' : '' }}">
            {{ $category->category_name }}
        </a>
    @endforeach
</div>

{{-- -------------------------- Bảng nội dung ------------------------------------ --}}
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark text-center">
        <tr>
            <th scope="col">STT</th>
            <th scope="col">Tên sản phẩm</th>
            <th scope="col">Số lượng</th>
            <th scope="col">Giá</th>
            <th scope="col">Image</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $index => $product)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>
                <a href="/products/{{ $product->product_id }}" class="fw-bold text-decoration-none">
                    {{ $product->nameprd }}
                </a>
            </td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->price }}</td>
            <td>
                <img src="{{ asset('images/'.$product->image_path) }}" alt="" width="80">
            </td>
{{---------------------------------------Sửa--------------------------------------------------------}}
            <td class="text-center">
                <a href="/products/{{ $product->product_id }}/edit" class="btn btn-sm btn-warning me-1">Edit</a>
                <form action="/products/{{ $product->product_id }}" method="post" style="display:inline;"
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

{{-- -------------------------- Phân trang ------------------------------------ --}}
<div class="d-flex justify-content-center mt-3">
    {{ $products->links('pagination::bootstrap-5') }}
</div>

@endsection
