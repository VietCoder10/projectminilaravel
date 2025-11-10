    @extends('layouts.home')
    @section('content')
    <h1>Update information</h1>
    <form action="/student/{{ $student->student_id }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <table>
        <tr>
            <th>Image</th>
            <td>
                <input type="file" name="image_path" placeholder="Nhập tên sinh viên" class="form-control">
            </td>
        </tr>
        <tr>
            <th>Name</th>
            <td><input type="text" name="namestd" placeholder="Nhập tên sinh viên" class="form-control" value="{{ $student->namestd }}"></td>
        </tr>
        <tr>
            <th>Date of birth</th>
            <td><input type="date" name="datestd" class="form-control" value="{{ old('datestd', $student->datestd) }}"></td>

            {{-- <td><input type="date" name="datestd" class="form-control" value="{{ old('datestd', $student->dasestd) }}"></td> --}}
        </tr>
        <tr>
            <th>Student Code</th>
            <td><input type="text" name="codestd" placeholder="Nhập mã sinh viên" class="form-control" value="{{ $student->codestd }}"></td>
        </tr>
        <tr>
            <th>Choose a class</th>
            <td>
                <Select name="class_id" class="form-control">
                    @foreach ($class as $item )
                            <option value="{{ $item->class_id }}"
                         {{ $student->class_id == $item->class_id ? 'selected' : '' }}>{{ $item->classname }}</option>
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