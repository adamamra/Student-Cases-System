@extends('layouts.app')

@section('title', 'تسجيل دائرة جديدة')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">تسجيل دائرة جديدة</h2>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row justify-content-center">
                    <!-- النموذج في منتصف الكرت -->
                    <div class="col-12 col-md-6 col-lg-5">
                        <form method="POST" action="{{ route('organization.register') }}" class="text-end">
                            @csrf

                            <div class="mb-3">
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="اسم الدائرة" autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="البريد الإلكتروني">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="رقم الهاتف">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <textarea id="address" name="address" rows="2" required
                                          class="form-control @error('address') is-invalid @enderror"
                                          placeholder="العنوان">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <input id="password" type="password" name="password" required
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="كلمة المرور">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <input id="password-confirm" type="password" name="password_confirmation" required
                                       class="form-control"
                                       placeholder="تأكيد كلمة المرور">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-secondary">
                                    تسجيل
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
