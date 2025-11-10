@extends('layouts.home')
@section('content')

<h1 class="text-center">Product Detail Of {{ $product->nameprd }}</h1>

<div style="display: flex; margin-top: 20px;">

    {{-- Bên trái: Ảnh sản phẩm --}}
    <div style="flex: 1; display: flex; justify-content: center; align-items: center;">
        <img src="{{ asset('images/' . $product->image_path) }}" 
             alt="{{ $product->nameprd }}" 
             style="width: 100%; max-width: 200px; height: auto; border: 1px solid #ccc; padding: 10px;">
    </div>
    {{-- Bên phải: Thông tin sản phẩm --}}
    <div style="flex: 1; padding: 10px;">
        <h3>Name: {{ $product->nameprd }}</h3>
        <p><strong>Price:</strong> ${{ $product->price }}</p>
        <p><strong>Stock:</strong> {{ $product->stock }}</p>
        <p><strong>Category:</strong> {{ optional($product->category)->category_name ?? 'N/A' }}</p>
        <p><strong>Supplier:</strong> {{ optional($product->suppliers)->namespl ?? 'N/A' }}</p>
    </div>

</div>

@endsection
