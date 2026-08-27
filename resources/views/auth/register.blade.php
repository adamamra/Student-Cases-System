@extends('layouts.app')

@section('title', 'تسجيل حساب جديد')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-gradient-primary text-white text-center py-4">
                    <h3 class="mb-0" style="color: black">إنشاء حساب جديد</h3>
                    <p class="mb-0 mt-2" style="color: black">انضم إلينا واحصل على تجربة فريدة</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    @if(session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                        @csrf

                        <!-- الاسم الكامل -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-user text-primary"></i>
                                </span>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       placeholder="أدخل الاسم الكامل">
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- رقم الهوية -->
                        <div class="mb-4">
                            <label for="id_number" class="form-label fw-bold">رقم الهوية <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-id-card text-primary"></i>
                                </span>
                                <input id="id_number" type="text" class="form-control form-control-lg @error('id_number') is-invalid @enderror" 
                                       name="id_number" value="{{ old('id_number') }}" required
                                       placeholder="أدخل رقم الهوية">
                            </div>
                            @error('id_number')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- رقم الطالب الجامعي -->
                        <div class="mb-4">
                            <label for="student_number" class="form-label fw-bold">رقم الطالب الجامعي <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-graduation-cap text-primary"></i>
                                </span>
                                <input id="student_number" type="text" class="form-control form-control-lg @error('student_number') is-invalid @enderror" 
                                       name="student_number" value="{{ old('student_number') }}" required
                                       placeholder="أدخل رقم الطالب الجامعي">
                            </div>
                            @error('student_number')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- رقم الجوال -->
                        <div class="mb-4">
                            <label for="phone" class="form-label fw-bold">رقم الجوال <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-phone text-primary"></i>
                                </span>
                                <span class="input-group-text bg-light">+972</span>
                                <input id="phone" type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                       name="phone" value="{{ old('phone') }}" required
                                       placeholder="05xxxxxxxx">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- البريد الإلكتروني -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-envelope text-primary"></i>
                                </span>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required
                                       placeholder="example@domain.com">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- الرمز السري -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold">الرمز السري <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-primary"></i>
                                </span>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password"
                                       inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                       placeholder="أدخل 4 أرقام">
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="form-text text-muted mt-1">يجب أن يتكون الرمز السري من 4 أرقام فقط</small>
                            @error('password')
                                <div class="invalid-feedback d-block mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- تأكيد الرمز السري -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-bold">تأكيد الرمز السري <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-primary"></i>
                                </span>
                                <input id="password-confirm" type="password" class="form-control form-control-lg" 
                                       name="password_confirmation" required autocomplete="new-password"
                                       inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                       placeholder="أعد إدخال الرمز السري">
                                <button class="btn btn-outline-secondary toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i> إنشاء الحساب
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <p class="mb-0">لديك حساب بالفعل؟ 
                                <a href="{{ route('login') }}" class="text-primary fw-bold">سجل دخولك من هنا</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    body {
        background-color: #f8f9fa;
    }
    .card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
    }
    .card-header {
        border-bottom: none;
    }
    .form-control, .input-group-text {
        border-color: #e9ecef;
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        border-color: #86b7fe;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem;
        font-weight: 600;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    }
    .input-group-text {
        background-color: #f8f9fa;
    }
    .toggle-password {
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Force numeric input for password fields
    document.querySelectorAll('input[inputmode="numeric"]').forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });
</script>
@endpush
@endsection
