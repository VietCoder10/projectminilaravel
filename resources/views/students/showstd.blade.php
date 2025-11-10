@extends('layouts.home')
@section('content')

{{-- -------------------------- Thêm ------------------------------------ --}}
<div class="d-flex justify-content-between align-items-center mb-3" style="margin-left: 10px; margin-top: 30px;">
    <!-- Nút thêm sinh viên -->
    <a href="{{ route('admin.student.create') }}" class="btn btn-primary" tabindex="1" role="button">
        Add a new student
    </a>

    <!---------------------------Tìm kiếm bên phải -------------------------->
    <form   action="{{ route('admin.student.index') }}" method="GET" class="d-flex" 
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
            <th scope="col">STT</th>
            <th scope="col">Tên sinh viên</th>
            <th scope="col">Mã sinh viên</th>
            <th scope="col">Lớp</th>
            <th scope="col">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $index => $student)
        <tr>
            <td class="text-center">{{ $index + 1 }}</td>
            <td>
                <a href="{{ route('admin.student.show',$student->student_id) }}" class="fw-bold text-decoration-none">
                    {{ $student->namestd }}
                </a>
            </td>
            <td>{{ $student->codestd }}</td>
            <td>
                <span class="badge bg-primary rounded-pill">
                    {{ optional($student->classes)->classname }}
                </span>
            </td>
            <td class="text-center">
    {{-------------------------------------------------EDIT----------------------------------------------------}}
                <a href="{{ route('admin.student.edit',$student->student_id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
    {{------------------------------------------------DELETE---------------------------------------------------}}
                <form action="{{ route('admin.student.destroy',$student->student_id) }}" 
                    method="post" 
                    style="display:inline;"
                    onsubmit="return confirm('Bạn có chắc chắn muốn xóa không');"
                    >
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        <!-- Hiển thị link phân trang -->
        <div class="d-flex justify-content-center mt-3">
            {{ $students->links('pagination::bootstrap-5') }}
        </div>
  
    </tbody>
</table>

@endsection
