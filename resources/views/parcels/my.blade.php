@extends('layouts.app')

@section('title', 'طلبات القضايا الطلابية الخاصة بي')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">طلبات القضايا الطلابية الخاصة بي</h4>
                <a href="{{ route('parcels.create') }}" class="btn btn-light btn-sm">طلب قضية طلابية جديد</a>
            </div>
            <div class="card-body">
                @if(($expiringSoonCount ?? 0) > 0)
                    <div class="alert alert-warning d-flex justify-content-between align-items-center">
                        <span>
                            لديك {{ $expiringSoonCount }} طلب(ات) قضايا طلابية ستنتهي مدة حفظها خلال يومين.
                        </span>
                        <small class="text-muted">يرجى متابعة طلباتك قبل انتهاء المدة.</small>
                    </div>
                @endif

                @if(($expiredCount ?? 0) > 0)
                    <div class="alert alert-danger">
                        يوجد {{ $expiredCount }} طلب(ات) انتهت مدة القضايا الطلابية لها ولم تُسلّم بعد.
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>رقم الطالب</th>
                                <th>الدائرة</th>
                                <th>عنوان القضية</th>
                                <th>الحالة</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parcels as $parcel)
                                <tr>
                                    <td>{{ $loop->iteration + ($parcels->currentPage() - 1) * $parcels->perPage() }}</td>
                                    <td>{{ $parcel->student_name ?? '-' }}</td>
                                    <td>{{ $parcel->student_number ?? '-' }}</td>
                                    <td>{{ optional($parcel->organization)->name ?? '-' }}</td>
                                    <td>{{ $parcel->case_title ?? '-' }}</td>
                                    <td>
                                        @php
                                            $statusLabel = [
                                                'pending' => 'قيد الانتظار',
                                                'in_progress' => 'قيد الانتظار',
                                                'delivered' => 'تم التسليم',
                                            ][$parcel->status] ?? $parcel->status;

                                            $statusClass = [
                                                'pending' => 'bg-warning text-dark',
                                                'in_progress' => 'bg-warning text-dark',
                                                'delivered' => 'bg-success',
                                            ][$parcel->status] ?? 'bg-secondary';
                                        @endphp
                                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td>{{ $parcel->created_at->format('Y-m-d H:i') }}</td>
                                    <td>
                                        @if($parcel->expires_at)
                                            {{ $parcel->expires_at->format('Y-m-d H:i') }}
                                            @if(now()->greaterThan($parcel->expires_at) && $parcel->status !== 'delivered')
                                                <span class="badge bg-danger ms-1">منتهية</span>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('parcels.show', $parcel->serial_number) }}" class="btn btn-sm btn-outline-primary">
                                            عرض التفاصيل
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">لا توجد طلبات قضايا طلابية حتى الآن</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($parcels->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $parcels->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
