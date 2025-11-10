@extends('layouts.home')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: linear-gradient(135deg, #74ABE2, #5563DE);">
    <div class="card shadow-lg p-4" style="width: 420px; border-radius: 1rem;">
        <h2 class="text-center mb-4 text-primary fw-bold">Đăng nhập tài khoản</h2>
        @if (session('message'))
            <div class="alret alert-success">
                {{ session('message') }}    
            </div>
        @endif
        <form action="{{ route('admin.postlogin') }}" method="POST" class="needs-validation" novalidate>
            @csrf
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
          <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Đăng nhập</button>

            <p class="text-center mt-3 mb-0">Đã có tài khoản?
                <a href="/admin/register" class="text-decoration-none fw-semibold text-primary">Đăng ký</a>
            </p>
        </form>

        {{-- Thông báo thành công --}}
        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif
    </div>
</div>
@endsection
