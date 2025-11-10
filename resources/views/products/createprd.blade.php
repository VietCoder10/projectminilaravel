    @extends('layouts.home')
    @section('content')
    <h1>Thêm thông tin sản phẩm</h1>
    <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <table>
        <tr>
            <th>Image</th>
            <td><input type="file" name="image_path" class="form-control"></td>
        </tr>
        <tr>
            <th>Name</th>
            <td><input type="text" name="nameprd" placeholder="Name product" class="form-control"></td>
        </tr>
        <tr>
            <th>Price/OneProduct</th>
            <td><input type="text" name="price" class="form-control" placeholder="Price/oneProduct"></td>
        </tr>
        <tr>
            <th>Stock</th>
            <td><input type="text" name="stock" placeholder="Stock" class="form-control"></td>
        </tr>
        <tr>
            <th>Choose a category</th>
            <td>
                <Select name="category_id" class="form-control">
                    @foreach ($categories as $category)
                            <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                    @endforeach
                </Select>
            </td>
        </tr>
        <tr>
            <th>Choose a supplier</th>
            <td>
                <Select name="supplier_id" class="form-control">
                    @foreach ($suppliers as $supplier )
                        <option value="{{ $supplier->supplier_id }}">{{ $supplier->namespl }}</option>
                    @endforeach
                </Select>
            </td>
        </tr>
    </table>
    <button class="btn btn-primary" type="submit">Submit</button>
    @if ($errors->any())
    <div>
            @foreach ($errors->all() as $error )
            <p class="text-danger">
                    {{ $error }}
            </p>
                    
            @endforeach
    </div>
            
    @endif
    </form>

    @endsection