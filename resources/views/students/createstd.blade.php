@extends('layouts.home')
@section('content')
<h1>Thêm thông tin sinh viên</h1>
<form action="{{ route('admin.student.store') }}" method="post" enctype="multipart/form-data">
@csrf
<table>
    <tr>
        <th>Image</th>
        <td><input type="file" name="image_path" placeholder="Nhập tên sinh viên" class="form-control"></td>
    </tr>
    <tr>
        <th>Name</th>
        <td><input type="text" name="namestd" placeholder="Nhập tên sinh viên" class="form-control"></td>
    </tr>
    <tr>
        <th>Date of birth</th>
        <td><input type="date" name="datestd" class="form-control"></td>
    </tr>
    <tr>
        <th>Student Code</th>
        <td><input type="text" name="codestd" placeholder="Nhập mã sinh viên" class="form-control"></td>
    </tr>
    <tr>
        <th>Choose a class</th>
        <td>
            <Select name="class_id" class="form-control">
                @foreach ($class as $item )
                        <option value="{{ $item->class_id }}">{{ $item->classname }}</option>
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