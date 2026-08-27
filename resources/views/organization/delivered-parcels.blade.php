@extends('layouts.organization')

@section('title', 'القضايا الطلابية المسلمة')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">القضايا الطلابية المسلمة</h5>
            <a href="{{ route('organization.dashboard') }}" class="btn btn-light btn-sm">
                <i class="fas fa-arrow-right me-1"></i> العودة
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>السيريال</th>
                            <th>اسم الطالب</th>
                            <th>رقم الطالب</th>
                            <th>الدائرة</th>
                            <th>عنوان القضية</th>
                            {{-- <th>تفاصيل القضية</th> --}}
                            <th>تاريخ التسليم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($parcels as $parcel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $parcel->serial_number ?? '-' }}</td>
                                <td>{{ $parcel->student_name ?? '-' }}</td>
                                <td>{{ $parcel->student_number ?? '-' }}</td>
                                <td>{{ optional($parcel->organization)->name ?? '-' }}</td>
                                <td>{{ $parcel->case_title ?? '-' }}</td>
                                <td>{{ $parcel->delivered_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد قضايا طلابية مسلمة بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($parcels->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $parcels->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
