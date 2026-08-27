@extends('layouts.app')

@section('title', 'القضايا الطلابية')

@section('content')
<style>
    .hover-lift {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.1) !important;
    }
    .gradient-bg {
        background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
    }
    .hero-pattern {
        background-image: radial-gradient(circle at 10% 20%, rgba(13, 110, 253, 0.03) 0%, transparent 50%);
    }
    .step-number {
        width: 28px;
        height: 28px;
        background: #0d6efd;
        color: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: bold;
        margin-left: 12px;
    }
    .card-icon {
        width: 64px;
        height: 64px;
        transition: all 0.2s ease;
    }
    .card:hover .card-icon {
        transform: scale(1.05);
    }
    @media (max-width: 768px) {
        .display-5 {
            font-size: 1.8rem;
        }
        .lead {
            font-size: 1rem;
        }
    }
</style>

<div class="container px-3 px-md-4">
    <!-- Hero Section -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="gradient-bg hero-pattern rounded-4 shadow-sm border-0 p-4 p-md-5 position-relative overflow-hidden">
                <!-- Decorative elements -->
                <div class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none;">
                    <div class="position-absolute top-0 end-0 bg-primary rounded-circle opacity-10" style="width: 200px; height: 200px; transform: translate(30%, -30%);"></div>
                    <div class="position-absolute bottom-0 start-0 bg-primary rounded-circle opacity-10" style="width: 150px; height: 150px; transform: translate(-20%, 20%);"></div>
                </div>
                
                <div class="position-relative text-center">
                    <div class="mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                            <i class="fas fa-gavel me-1"></i> نظام متطور
                        </span>
                    </div>
                    <h1 class="display-5 fw-bold mb-3">مرحباً بك في نظام القضايا الطلابية</h1>
                    <p class="lead mb-4 text-muted">نظام متكامل لإدارة القضايا الطلابية ومتابعتها بكل سهولة وشفافية</p>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="fas fa-plus-circle me-2"></i>تقديم قضية جديدة
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift text-center p-3">
                <div class="card-body">
                    <div class="card-icon bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="fas fa-file-signature fa-2x text-primary"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-2">القضايا الطلابية</h5>
                    <p class="card-text text-muted small">تقديم ومتابعة القضايا الطلابية إلكترونياً بكل مرونة وسرعة.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift text-center p-3">
                <div class="card-body">
                    <div class="card-icon bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="fas fa-shield-alt fa-2x text-success"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-2">متابعة الحالات</h5>
                    <p class="card-text text-muted small">استعراض حالة كل طلب والوصول لتفاصيله في أي وقت.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-lift text-center p-3">
                <div class="card-body">
                    <div class="card-icon bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                        <i class="fas fa-bell fa-2x text-info"></i>
                    </div>
                    <h5 class="card-title fw-semibold mb-2">تنبيهات وإشعارات</h5>
                    <p class="card-text text-muted small">استقبال إشعارات بحالة الطلبات والقرارات الجديدة.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Start + Extra Info Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-rocket text-primary me-2"></i>خطوات البدء السريع
                    </h5>
                </div>
                <div class="card-body pt-2 px-4 pb-4">
                    <ol class="list-unstyled mb-0">
                        <li class="mb-3 d-flex align-items-start">
                            <span class="step-number flex-shrink-0">1</span>
                            <span class="flex-grow-1">تسجيل الدخول إلى حسابك في النظام.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="step-number flex-shrink-0">2</span>
                            <span class="flex-grow-1">إضافة بيانات المستفيد وبيانات القضية الطلابية.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="step-number flex-shrink-0">3</span>
                            <span class="flex-grow-1">متابعة حالة الطلب حتى إصدار القرار النهائي.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="step-number flex-shrink-0 bg-secondary">4</span>
                            <span class="flex-grow-1">
                                <a href="https://www.youtube.com/watch?v=68x1rkcNH6I" target="_blank" class="text-decoration-none">
                                    <i class="fab fa-youtube text-danger me-1"></i>فيديو تعليمي لمساعدتك في تقديم القضية الخاصة بك
                                    <i class="fas fa-external-link-alt ms-1 small"></i>
                                </a>
                            </span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card border-0 shadow-sm h-100 rounded-4 bg-primary bg-opacity-5">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-headset fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">تحتاج مساعدة؟</h5>
                    <p class="text-muted small mb-3">فريق الدعم الفني جاهز لمساعدتك على مدار الساعة</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill btn-sm px-4">
                        <i class="fas fa-envelope me-1"></i>تواصل معنا
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection