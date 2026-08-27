@extends('layouts.organization')

@section('title', 'تفاصيل القضية الطلابية')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">تفاصيل القضية الطلابية</h4>
                    <a href="{{ route('organization.dashboard') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-right me-1"></i> العودة
                    </a>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h5 class="alert-heading">الرقم التسلسلي: <strong>{{ $parcel->serial_number }}</strong></h5>
                        @php
                            $statusLabel = [
                                'pending' => 'قيد الانتظار',
                                'in_progress' => 'قيد الانتظار',
                                'delivered' => 'تم الحل',
                            ][$parcel->status] ?? $parcel->status;
                        @endphp
                        <p class="mb-0">حالة الطلب: 
                            <span class="badge {{ $parcel->status == 'delivered' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $statusLabel }}
                            </span>
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <!-- معلومات الطالب -->
                            <tr>
                                <th colspan="2" class="bg-light"><i class="fas fa-user-graduate ms-2"></i>معلومات الطالب</th>
                            </tr>
                            <tr>
                                <th class="w-50">اسم الطالب (رباعي)</th>
                                <td>{{ $parcel->student_name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>رقم الطالب الجامعي</th>
                                <td>{{ $parcel->student_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>الكلية</th>
                                <td>{{ $parcel->college ?? '-' }}</td>
                            </tr>
                            <!-- معلومات الدائرة -->
                            <tr>
                                <th colspan="2" class="bg-light"><i class="fas fa-building ms-2"></i>معلومات الدائرة</th>
                            </tr>
                            <tr>
                                <th>اسم الدائرة</th>
                                <td>{{ optional($parcel->organization)->name ?? '-' }}</td>
                            </tr>
                            <!-- معلومات القضية -->
                            <tr>
                                <th colspan="2" class="bg-light"><i class="fas fa-file-alt ms-2"></i>معلومات القضية الطلابية</th>
                            </tr>
                            <tr>
                                <th>عنوان القضية</th>
                                <td>{{ $parcel->case_title ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>محتوى القضية</th>
                                <td>{{ $parcel->case_content ?? '-' }}</td>
                            </tr>
                            <!-- معلومات إضافية -->
                            <tr>
                                <th colspan="2" class="bg-light"><i class="fas fa-info-circle ms-2"></i>معلومات إضافية</th>
                            </tr>
                            <tr>
                                <th>تاريخ الإنشاء</th>
                                <td>{{ $parcel->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            @if($parcel->delivered_at)
                                <tr>
                                    <th>تاريخ التسليم</th>
                                    <td>{{ $parcel->delivered_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>

                    @if($parcel->status !== 'delivered')
                        <div class="mt-4">
                            <h5 class="mb-3">تحديث حالة القضية</h5>
                            <form action="{{ route('organization.parcels.update-status', $parcel->id) }}" method="POST" class="row g-3">
                                @csrf
                                @method('PATCH')
                                
                                <div class="col-md-6">
                                    <label for="status" class="form-label">الحالة الجديدة</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="">-- اختر الحالة --</option>
                                        <option value="pending" {{ $parcel->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                                        <option value="in_progress">قيد المعالجة</option>
                                        <option value="delivered">تم الحل</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-save me-1"></i> حفظ التحديث
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-success mt-4">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>تم حل هذه القضية الطلابية ✓</strong>
                            <br>
                            <small class="text-muted">يمكنك عرض القضايا المحلولة من صفحة "الطلبات المسلّمة"</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
