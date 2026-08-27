@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">تسجيل الدخول</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                    <div class="mb-3">
                        <label for="login" class="form-label">البريد الإلكتروني أو رقم الهوية</label>
                        <input id="login" type="text" class="form-control @error('login') is-invalid @enderror" 
                               name="login" value="{{ old('login') }}" required autofocus
                               placeholder="أدخل البريد الإلكتروني أو رقم الهوية">
                        
                        @error('login')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="current-password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            تذكرني
                        </label>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>دخول كمستخدم
                        </button>
                        
                        <div class="text-center my-2">
                            <span class="text-muted">أو</span>
                        </div>
                        
                        <a href="{{ route('organization.login') }}" class="btn btn-success">
                            <i class="fas fa-building me-2"></i>تسجيل دخول كدائرة
                        </a>
                        
                        <div class="text-center my-2">
                            <span class="text-muted">ليس لديك حساب؟</span>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="{{ route('register') }}" class="btn btn-outline-primary flex-grow-1">
                                <i class="fas fa-user-plus me-2"></i>تسجيل مستخدم جديد
                            </a>
                            <a href="{{ route('organization.register') }}" class="btn btn-outline-success flex-grow-1">
                                <i class="fas fa-building me-2"></i>تسجيل دائرة جديدة
                            </a>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                            نسيت الرمز السري؟
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
