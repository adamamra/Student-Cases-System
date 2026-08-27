@extends('admin.layout')

@section('title', 'لوحة التحكم')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">مرحباً بك في لوحة التحكم</h1>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">إجمالي المستخدمين</h6>
                        <h2 class="mb-0">{{ \App\Models\User::count() }}</h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">المستخدمون المفعلون</h6>
                        <h2 class="mb-0">{{ \App\Models\User::where('is_approved', true)->count() }}</h2>
                    </div>
                    <i class="fas fa-user-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase">في انتظار الموافقة</h6>
                        <h2 class="mb-0">{{ \App\Models\User::where('is_approved', false)->count() }}</h2>
                    </div>
                    <i class="fas fa-user-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">أحدث طلبات التسجيل</h5>
    </div>
    <div class="card-body">
        @php
            $pendingUsers = \App\Models\User::where('is_approved', false)
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
        @endphp
        
        @if($pendingUsers->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>رقم الهوية</th>
                            <th>البريد الإلكتروني</th>
                            <th>تاريخ الطلب</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->id_number }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('admin.users.approve', $user->id) }}" class="btn btn-sm btn-success" 
                                       onclick="return confirm('هل أنت متأكد من الموافقة على هذا المستخدم؟')">
                                        <i class="fas fa-check"></i> موافقة
                                    </a>
                                    <a href="{{ route('admin.users.destroy', $user->id) }}" class="btn btn-sm btn-danger" 
                                       onclick="event.preventDefault(); if(confirm('هل أنت متأكد من رفض هذا الطلب وحذف الحساب؟')) { document.getElementById('delete-form-{{ $user->id }}').submit(); }">
                                        <i class="fas fa-times"></i> رفض
                                    </a>
                                    <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">عرض الكل</a>
            </div>
        @else
            <div class="alert alert-info mb-0">لا توجد طلبات تسجيل جديدة</div>
        @endif
    </div>
</div>
@endsection
