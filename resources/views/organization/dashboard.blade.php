@extends('layouts.organization')

@section('title', 'لوحة تحكم الدائرة')

@section('content')
<div class="container py-4">

    <!-- أزرار الوصول السريع -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="{{ route('organization.pending-parcels') }}" class="card text-decoration-none h-100 shadow-sm border-0" style="transition: all 0.3s;">
                <div class="card-body text-center py-4">
                    <i class="fas fa-hourglass-half text-warning" style="font-size: 2rem;"></i>
                    <h5 class="card-title mt-3 mb-2">طلبات قيد الانتظار</h5>
                    <p class="card-text text-muted mb-0">عرض جميع الطلبات المعلقة ({{ $stats['pending'] }})</p>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('organization.delivered-parcels') }}" class="card text-decoration-none h-100 shadow-sm border-0" style="transition: all 0.3s;">
                <div class="card-body text-center py-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                    <h5 class="card-title mt-3 mb-2">الطلبات المسلمة</h5>
                    <p class="card-text text-muted mb-0">عرض الطلبات المنجزة ({{ $stats['delivered'] }})</p>
                </div>
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        لوحة تحكم المؤسسة
                    </h5>
                </div>

                <div class="card-body">
                    @if(session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="search-section mb-4">
                        <h5 class="mb-3"><i class="fas fa-search me-2"></i>بحث عن طلب قضية طلابية</h5>
                        <form method="GET" action="{{ route('organization.parcels.search') }}" class="row g-3">
                            @csrf
                            <div class="col-md-8">
                                <div class="input-group">
                                    <input type="text" 
                                           name="serial_number" 
                                           class="form-control form-control-lg" 
                                           placeholder="أدخل رقم السيريال للبحث"
                                           value="{{ request('serial_number', '') }}"
                                           required>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search me-1"></i> بحث
                                    </button>
                                </div>
                                @error('serial_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </form>
                    </div>

                    @isset($parcel)
                        <div class="parcel-details mt-4">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="fas fa-box-open me-2"></i>
                                        تفاصيل طلب القضية الطلابية
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold">حالة الطلب الحالية</span>
                                            <span class="badge bg-{{ $parcel->status == 'delivered' ? 'success' : 'warning' }}">
                                                {{ $parcel->status == 'delivered' ? 'تم التسليم' : 'قيد الانتظار' }}
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between text-center small">
                                            <div class="flex-fill">
                                                <div class="rounded-circle mx-auto mb-1 {{ $parcel->status == 'delivered' || $parcel->status == 'pending' || $parcel->status == 'in_progress' ? 'bg-primary' : 'bg-light border' }}" style="width: 20px; height: 20px;"></div>
                                                <div>تم إنشاء الطلب</div>
                                            </div>
                                            <div class="flex-fill position-relative">
                                                <div class="position-absolute top-50 start-0 w-100 border-top" style="z-index:-1;"></div>
                                            </div>
                                            <div class="flex-fill">
                                                <div class="rounded-circle mx-auto mb-1 {{ $parcel->status == 'delivered' ? 'bg-primary' : 'bg-light border' }}" style="width: 20px; height: 20px;"></div>
                                                <div>تم التسليم</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">رقم السيريال:</div>
                                        <div class="col-md-8">{{ $parcel->serial_number }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">حالة الطلب:</div>
                                        <div class="col-md-8">
                                            <span class="badge bg-{{ $parcel->status == 'delivered' ? 'success' : 'warning' }}">
                                                {{ $parcel->status == 'delivered' ? 'تم التسليم' : 'قيد الانتظار' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">تاريخ الإنشاء:</div>
                                        <div class="col-md-8">{{ $parcel->created_at->format('Y-m-d') }}</div>
                                    </div>

                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-file-alt me-2"></i>معلومات القضية الطلابية</h6>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">عنوان القضية:</div>
                                        <div class="col-md-8">{{ $parcel->case_title ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">محتوى القضية:</div>
                                        <div class="col-md-8">{{ $parcel->case_content ?? 'غير محدد' }}</div>
                                    </div>

                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-user-graduate me-2"></i>معلومات الطالب</h6>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">اسم الطالب (رباعي):</div>
                                        <div class="col-md-8">{{ $parcel->student_name ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الطالب الجامعي:</div>
                                        <div class="col-md-8">{{ $parcel->student_number ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">الكلية:</div>
                                        <div class="col-md-8">{{ $parcel->college ?? 'غير محدد' }}</div>
                                    </div>

                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-user-shield me-2"></i>معلومات الوصي</h6>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">اسم الوصي:</div>
                                        <div class="col-md-8">غير محدد</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الجوال:</div>
                                        <div class="col-md-8">غير محدد</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الهوية:</div>
                                        <div class="col-md-8">غير محدد</div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-4 fw-bold">اسم الدائرة / الفرع:</div>
                                        <div class="col-md-8">{{ $parcel->branch_name ?? 'غير محدد' }}</div>
                                    </div>

                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-user me-2"></i>معلومات مرسل طلب القضية الطلابية</h6>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">الاسم:</div>
                                        <div class="col-md-8">{{ $parcel->sender_name ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الهاتف:</div>
                                        <div class="col-md-8">{{ $parcel->sender_phone ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الهوية:</div>
                                        <div class="col-md-8">{{ $parcel->sender_id_number ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 fw-bold">العنوان:</div>
                                        <div class="col-md-8">{{ $parcel->sender_address ?? 'غير محدد' }}</div>
                                    </div>

                                    <hr>
                                    <h6 class="mb-3"><i class="fas fa-user me-2"></i>معلومات المستلم</h6>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">الاسم:</div>
                                        <div class="col-md-8">{{ $parcel->receiver_name ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الهاتف:</div>
                                        <div class="col-md-8">{{ $parcel->receiver_phone ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-4 fw-bold">رقم الهوية:</div>
                                        <div class="col-md-8">{{ $parcel->receiver_id_number ?? 'غير محدد' }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 fw-bold">العنوان:</div>
                                        <div class="col-md-8">{{ $parcel->receiver_address ?? 'غير محدد' }}</div>
                                    </div>

                                    @if($parcel->notes)
                                        <hr>
                                        <div class="row">
                                            <div class="col-12">
                                                <h6 class="fw-bold">ملاحظات إضافية:</h6>
                                                <p>{{ $parcel->notes }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-footer bg-light">
                                    <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                                        <a href="{{ route('organization.dashboard') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-right me-1"></i> رجوع
                                        </a>

                                        @if($parcel->status != \App\Models\Parcel::STATUS_DELIVERED)
                                            <form action="{{ route('organization.parcels.update-status', $parcel) }}" method="POST" class="w-100 w-md-auto">
                                                @csrf
                                                @method('PATCH')

                                                <div class="row g-2 mb-2">
                                                    <div class="col-md-3">
                                                        <input type="text" name="receiver_name" class="form-control form-control-sm" placeholder="اسم المستلم" value="{{ old('receiver_name', $parcel->receiver_name) }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" name="receiver_phone" class="form-control form-control-sm" placeholder="جوال المستلم" value="{{ old('receiver_phone', $parcel->receiver_phone) }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" name="receiver_id_number" class="form-control form-control-sm" placeholder="هوية المستلم" value="{{ old('receiver_id_number', $parcel->receiver_id_number) }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input type="text" name="receiver_address" class="form-control form-control-sm" placeholder="عنوان المستلم" value="{{ old('receiver_address', $parcel->receiver_address) }}">
                                                    </div>
                                                </div>

                                                <input type="hidden" name="status" value="{{ \App\Models\Parcel::STATUS_DELIVERED }}">
                                                <button type="submit" class="btn btn-success w-100 w-md-auto">
                                                    <i class="fas fa-check me-1"></i>
                                                    تأكيد التسليم
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
