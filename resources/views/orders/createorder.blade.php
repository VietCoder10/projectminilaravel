@extends('layouts.home')
@section('content')
<h1>Add Order</h1>
<form action="{{ route('admin.orders.store') }}" method="post" enctype="multipart/form-data">
@csrf
<table>
    <tr>
        <th>Order Name:</th>
        <td><input type="text" name="order_name" placeholder="Order Name" class="form-control"></td>
    </tr>
    <tr>
        <th>Order Date: </th>
        <td><input type="date" name="order_date" placeholder="Order Date" class="form-control"></td>
    </tr>
</table>
<button class="btn btn-primary" type="submit">Submit</button>
</form>

@endsection