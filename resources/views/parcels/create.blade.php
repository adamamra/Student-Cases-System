@extends('layouts.app')

@section('title', 'طلب قضية طلابية جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">طلب قضية طلابية جديد</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('parcels.store') }}" method="POST">
                    @csrf

                    <!-- معلومات الطالب -->
                    <h5 class="mb-3">معلومات الطالب</h5>
                    
                    <div class="mb-3">
                        <label for="student_name" class="form-label">اسم الطالب (رباعي)</label>
                        <input type="text" class="form-control @error('student_name') is-invalid @enderror" id="student_name" name="student_name" required placeholder="أدخل الاسم الرباعي للطالب">
                        @error('student_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="student_number" class="form-label">رقم الطالب الجامعي</label>
                        <input type="text" class="form-control @error('student_number') is-invalid @enderror" id="student_number" name="student_number" required placeholder="أدخل رقم الطالب الجامعي">
                        @error('student_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="organization_id" class="form-label">الدائرة</label>
                        <select class="form-select @error('organization_id') is-invalid @enderror" id="organization_id" name="organization_id" required>
                            <option value="">-- اختر الدائرة --</option>
                            @foreach(($organizations ?? []) as $org)
                                <option value="{{ $org->id }}" {{ old('organization_id') == $org->id ? 'selected' : '' }}>{{ $org->name }}</option>
                            @endforeach
                        </select>
                        @error('organization_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="college" class="form-label">الكلية</label>
                        <select class="form-select @error('college') is-invalid @enderror" id="college" name="college" required>
                            <option value="">-- اختر الكلية --</option>
                            @foreach(($colleges ?? []) as $college)
                                <option value="{{ $college }}" {{ old('college') == $college ? 'selected' : '' }}>{{ $college }}</option>
                            @endforeach
                        </select>
                        @error('college')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- معلومات القضية -->
                    <h5 class="mt-4 mb-3">معلومات القضية الطلابية</h5>
                    
                    <div class="mb-3">
                        <label for="case_title" class="form-label">عنوان القضية الطلابية</label>
                        <input type="text" class="form-control @error('case_title') is-invalid @enderror" id="case_title" name="case_title" required placeholder="أدخل عنوان القضية">
                        @error('case_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="case_content" class="form-label">محتوى القضية الطلابية</label>
                        <textarea class="form-control @error('case_content') is-invalid @enderror" id="case_content" name="case_content" rows="4" required placeholder="اشرح تفاصيل القضية الطلابية"></textarea>
                        @error('case_content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">حفظ الطلب</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
