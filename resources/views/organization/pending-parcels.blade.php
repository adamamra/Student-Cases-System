@extends('layouts.organization')

@section('title', 'طلبات قيد الانتظار')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>
                    <i class="fas fa-hourglass-half me-2"></i>
                    طلبات قيد الانتظار
                </h2>
                <a href="{{ route('organization.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-right me-1"></i> العودة للوحة التحكم
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        جميع القضايا الطلابية قيد الانتظار
                        <span class="badge bg-dark float-end">{{ $pendingParcels->total() }} طلب</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($pendingParcels->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>اسم الطالب</th>
                                        <th>رقم الطالب</th>
                                        <th>الكلية</th>
                                        <th>عنوان القضية</th>
                                        <th>رقم السيريال</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingParcels as $index => $parcel)
                                        <tr>
                                            <td class="text-muted">{{ ($pendingParcels->currentPage() - 1) * $pendingParcels->perPage() + $loop->iteration }}</td>
                                            <td class="fw-bold">{{ $parcel->student_name }}</td>
                                            <td>{{ $parcel->student_number }}</td>
                                            <td>{{ $parcel->college }}</td>
                                            <td>{{ Str::limit($parcel->case_title, 30) }}</td>
                                            <td>
                                                <code class="bg-light p-2 rounded">{{ $parcel->serial_number }}</code>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $parcel->created_at->format('Y-m-d') }}</small>
                                                <br>
                                                <small class="text-muted">{{ $parcel->created_at->format('H:i') }}</small>
                                            </td>
                                            <td>
                                                @php
                                                    $statusLabel = [
                                                        'pending' => 'قيد الانتظار',
                                                        'in_progress' => 'قيد المعالجة',
                                                        'delivered' => 'تم الحل',
                                                    ][$parcel->status] ?? $parcel->status;
                                                    
                                                    $badgeClass = match($parcel->status) {
                                                        'delivered' => 'bg-success',
                                                        'in_progress' => 'bg-info',
                                                        default => 'bg-warning text-dark',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('organization.parcels.show', $parcel->serial_number) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> عرض
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($pendingParcels->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $pendingParcels->links() }}
                            </div>
                        @endif
                    @else
                        <div class="alert alert-success text-center mb-0">
                            <i class="fas fa-check-circle me-2 fs-4"></i>
                            <h5>لا توجد طلبات قيد الانتظار</h5>
                            <p class="mb-0">جميع الطلبات تم التعامل معها بنجاح!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
