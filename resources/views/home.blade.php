@extends('layouts.app')

@section('title', 'الرئيسية - نظام الأمناء الشرعيين')

@section('breadcrumb')
    <li class="breadcrumb-item active">الرئيسية</li>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <h1><i class="fas fa-balance-scale"></i> نظام الأمناء الشرعيين</h1>
            <p>محافظة إب - الجمهورية اليمنية</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-users text-primary"></i>
                <h3>{{ App\Models\Notary::count() }}</h3>
                <p>إجمالي الأمناء</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-map-marker-alt text-success"></i>
                <h3>{{ App\Models\Notary::pluck('districts_coverage')->unique()->count() }}</h3>
                <p>مناطق الاختصاص</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-graduation-cap text-warning"></i>
                <h3>{{ App\Models\Notary::pluck('qualification')->unique()->count() }}</h3>
                <p>المؤهلات</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-id-card text-info"></i>
                <h3>{{ App\Models\Notary::where('license_expiry_date', '>', now())->count() }}</h3>
                <p>تراخيص سارية</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-3"><i class="fas fa-bolt"></i> إجراءات سريعة</h3>
        </div>
        <div class="col-md-4 mb-3">
            <a href="{{ route('notaries.index') }}" class="btn btn-primary btn-lg w-100">
                <i class="fas fa-users"></i>
                <span class="d-block mt-2">عرض جميع الأمناء</span>
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-success btn-lg w-100" onclick="showComingSoon()">
                <i class="fas fa-search"></i>
                <span class="d-block mt-2">بحث متقدم</span>
            </button>
        </div>
        <div class="col-md-4 mb-3">
            <button class="btn btn-warning btn-lg w-100" onclick="showComingSoon()">
                <i class="fas fa-print"></i>
                <span class="d-block mt-2">طباعة تقارير</span>
            </button>
        </div>
    </div>

    <!-- Recent Notaries -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> آخر الأمناء المضافين</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>جهة العمل</th>
                                    <th>منطقة الاختصاص</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $recentNotaries = App\Models\Notary::orderBy('id', 'desc')->take(5)->get();
                                @endphp
                                @foreach($recentNotaries as $notary)
                                    <tr>
                                        <td>
                                            <strong>{{ $notary->first_name }} {{ $notary->family_name }}</strong>
                                        </td>
                                        <td>{{ $notary->workplace }}</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ $notary->districts_coverage }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('notaries.show', $notary->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> عرض
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> توزيع المؤهلات</h5>
                </div>
                <div class="card-body">
                    @php
                        $qualifications = App\Models\Notary::selectRaw('qualification, count(*) as count')
                            ->groupBy('qualification')
                            ->orderBy('count', 'desc')
                            ->take(5)
                            ->get();
                    @endphp
                    @foreach($qualifications as $qual)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $qual->qualification }}</span>
                            <span class="badge bg-primary">{{ $qual->count }}</span>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ ($qual->count / App\Models\Notary::count()) * 100 }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> معلومات النظام</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-database"></i> قاعدة البيانات</h6>
                            <p class="text-muted">نظام إدارة قواعد بيانات MySQL مع Laravel</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-shield-alt"></i> الأمان</h6>
                            <p class="text-muted">نظام محمي مع تشفير البيانات الحساسة</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-mobile-alt"></i> التوافق</h6>
                            <p class="text-muted">متوافق مع جميع الأجهزة والمتصفحات</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-language"></i> اللغة</h6>
                            <p class="text-muted">واجهة عربية بالكامل مع خط تجوال</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
