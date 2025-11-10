@extends('layouts.home')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: linear-gradient(135deg, #74ABE2, #5563DE);">
    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 1rem;">
        <h2 class="text-center mb-4 text-primary fw-bold">Đăng ký tài khoản</h2>
        @if (session('message'))
            <div class="alret alert-success">
                {{ session('message') }}
            </div>
        @endif
        <form action="{{ route('admin.postregister') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Tên người dùng</label>
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Nhập tên của bạn" value="{{ old('name') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="Nhập email" value="{{ old('email') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nhập lại mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white"><i class="bi bi-shield-lock-fill"></i></span>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Đăng ký</button>

            <p class="text-center mt-3 mb-0">Đã có tài khoản?
                <a href="/admin/login" class="text-decoration-none fw-semibold text-primary">Đăng nhập</a>
            </p>
        </form>

        {{-- Thông báo lỗi --}}
        @if ($errors->any())
        <div class="mt-3 text-danger">
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger py-1 mb-2">{{ $error }}</div>
            @endforeach
        </div>
        @endif

        {{-- Thông báo thành công --}}
        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif
    </div>
</div>
@endsection
