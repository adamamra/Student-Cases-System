@extends('layouts.app')

@section('title', 'تفاصيل الطلب')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">تفاصيل الطلب</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5 class="alert-heading">الرقم التسلسلي: <strong>{{ $parcel->serial_number }}</strong></h5>
                    @php
                        $statusLabel = [
                            'pending' => 'قيد الانتظار',
                            'in_progress' => 'قيد الانتظار',
                            'delivered' => 'تم حل القضيه ',
                        ][$parcel->status] ?? $parcel->status;
                    @endphp
                    <p class="mb-0">حالة الطلب: 
                        <span class="badge {{ $parcel->status == 'delivered' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $statusLabel }}
                        </span>
                    </p>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between text-center small mb-2">
                        <div class="flex-fill">
                            <div class="rounded-circle mx-auto mb-1 {{ $parcel->status == 'delivered' || $parcel->status == 'pending' || $parcel->status == 'in_progress' ? 'bg-primary' : 'bg-light border' }}" style="width: 18px; height: 18px;"></div>
                            <div>تم إرسال الطلب</div>
                        </div>
                        <div class="flex-fill position-relative">
                            <div class="position-absolute top-50 start-0 w-100 border-top" style="z-index:-1;"></div>
                        </div>
                        <div class="flex-fill">
                            <div class="rounded-circle mx-auto mb-1 {{ $parcel->status == 'delivered' ? 'bg-primary' : 'bg-light border' }}" style="width: 18px; height: 18px;"></div>
                            <div>تم حل القضية</div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <!-- معلومات الطالب -->
                        <tr>
                            <th colspan="2"  style="background-color: #006bff;"><i class="fas fa-user-graduate ms-2"></i>معلومات الطالب</th>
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
                            <th colspan="2"  style="background-color: #006bff;"><i class="fas fa-building ms-2"></i>معلومات الدائرة</th>
                        </tr>
                        <tr>
                            <th>اسم الدائرة</th>
                            <td>{{ optional($parcel->organization)->name ?? '-' }}</td>
                        </tr>
                        <!-- معلومات القضية -->
                        <tr>
                            <th colspan="2"  style="background-color: #006bff;"><i class="fas fa-file-alt ms-2"></i>معلومات القضية الطلابية</th>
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
                            <th colspan="2" style="background-color: #006bff;"><i class="fas fa-info-circle ms-2"></i>معلومات إضافية</th>
                        </tr>
                        {{-- <tr>
                            <th>اسم الدائرة / الفرع</th>
                            <td>{{ $parcel->branch_name }}</td>
                        </tr> --}}
                        <tr>
                            <th>تاريخ الإنشاء</th>
                            <td>{{ $parcel->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    </table>
                </div>

                <hr>
                <h5 class="mb-3"><i class="fas fa-history ms-1"></i>سجل حالة الطلب</h5>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-1">
                        <span class="fw-bold">تم إنشاء الطلب:</span>
                        <span class="text-muted">{{ $parcel->created_at->format('Y-m-d H:i') }}</span>
                    </li>
                    @if($parcel->delivered_at)
                        <li class="mb-1">
                            <span class="fw-bold">تم حل القضية:</span>
                            <span class="text-muted">{{ $parcel->delivered_at->format('Y-m-d H:i') }}</span>
                        </li>
                    @endif
                    <li>
                        <span class="fw-bold">آخر تحديث:</span>
                        <span class="text-muted">{{ $parcel->updated_at->format('Y-m-d H:i') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
