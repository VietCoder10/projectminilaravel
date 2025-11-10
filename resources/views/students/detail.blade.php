@extends('layouts.home')
@section('content')
<h1>Thông tin cá nhân</h1>
<table style="width:50%; margin:30px; border-collapse:collapse; font-size:30px; text-align:left">
    <tr>
            <td colspan="2" style="text-align:left;border: 30px">
            <img src="{{ asset('images/'.$student->image_path) }}" alt="Ảnh sinh viên" style="width:300px; height:300px; object-fit:cover; border:1px solid #ccc;">
            </td>
    </tr>
    <tr>
        <th>Họ tên:</th>
        <td> {{ $student->namestd }}</td>
    </tr>
    <tr>
        <th>Ngày sinh:</th>
        <td>{{ $student->datestd }}</td>
    </tr>
    <tr>
        <th>Ngày sinh:</th>
        <td> {{ $student->codestd }}</td>
    </tr>
        <tr>
        <th>Ngày sinh:</th>
        <td> {{ optional($student->classes)->classname }}</td>
    </tr>    
</table>
@endsection