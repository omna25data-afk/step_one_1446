@extends('layouts.app')

@section('title', 'الأمناء الشرعيين - نظام الأمناء الشرعيين')

@section('breadcrumb')
    <li class="breadcrumb-item active">الأمناء</li>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <h1><i class="fas fa-users"></i> سجل الأمناء الشرعيين</h1>
            <p>محافظة إب - الجمهورية اليمنية</p>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-users"></i>
                <h3>{{ $notaries->count() }}</h3>
                <p>إجمالي الأمناء</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>{{ $notaries->pluck('districts_coverage')->unique()->count() }}</h3>
                <p>مناطق الاختصاص</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-graduation-cap"></i>
                <h3>{{ $notaries->pluck('qualification')->unique()->count() }}</h3>
                <p>المؤهلات</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card">
                <i class="fas fa-id-card"></i>
                <h3>{{ $notaries->where('license_expiry_date', '>', now())->count() }}</h3>
                <p>تراخيص سارية</p>
            </div>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
        <div class="card-header" style="background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; border-radius: 16px 16px 0 0; border: none;">
            <h5 class="mb-0"><i class="fas fa-search"></i> البحث في الأمناء</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('notaries.search') }}" method="GET">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="search-box" style="width: 100%;">
                            <input type="text" name="q" class="form-control" 
                                   placeholder="ابحث بالاسم، رقم الهوية، جهة العمل، أو العنوان..." 
                                   value="{{ $query ?? '' }}"
                                   style="padding: 12px 45px 12px 20px; font-size: 0.95rem;">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn w-100" style="background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; border: none; padding: 12px; border-radius: 12px; font-weight: 600;">
                            <i class="fas fa-search"></i> بحث
                        </button>
                    </div>
                </div>
                @if(isset($query))
                    <div class="mt-3">
                        <span class="badge" style="background: var(--info-color); color: white; padding: 8px 12px;">نتائج البحث: "{{ $query }}"</span>
                        <a href="{{ route('notaries.index') }}" class="btn btn-sm" style="background: var(--secondary-color); color: white; border: none; border-radius: 8px;">
                            <i class="fas fa-times"></i> مسح البحث
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, var(--success-color), #059669); color: white; border-radius: 16px 16px 0 0; border: none;">
            <h5 class="mb-0"><i class="fas fa-table"></i> قائمة الأمناء الشرعيين</h5>
            <span class="badge" style="background: rgba(255,255,255,0.2); color: white; padding: 8px 16px;">{{ $notaries->count() }} أمين</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">#</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">الاسم الكامل</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">رقم الهوية</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">جهة العمل</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">المؤهل</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">منطقة الاختصاص</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">رقم الهاتف</th>
                            <th style="font-weight: 600; color: var(--primary-color); border-bottom: 2px solid #e2e8f0;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notaries as $index => $notary)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="font-weight: 600; color: var(--secondary-color);">{{ $index + 1 }}</td>
                                <td>
                                    <strong style="color: var(--primary-color);">{{ $notary->first_name }} {{ $notary->second_name }} {{ $notary->third_name }} 
                                    @if($notary->fourth_name) {{ $notary->fourth_name }} @endif
                                    {{ $notary->family_name }}</strong>
                                </td>
                                <td style="font-family: monospace; background: #f8fafc; padding: 8px 12px; border-radius: 6px;">{{ $notary->id_number }}</td>
                                <td>{{ $notary->workplace }}</td>
                                <td>
                                    <span class="badge" style="background: var(--danger-color); color: white; padding: 6px 10px; border-radius: 6px;">{{ $notary->qualification }}</span>
                                </td>
                                <td>
                                    <span class="badge" style="background: var(--warning-color); color: white; padding: 6px 10px; border-radius: 6px;">{{ $notary->districts_coverage }}</span>
                                </td>
                                <td>{{ $notary->phone_number ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('notaries.show', $notary->id) }}" 
                                       class="btn" style="background: var(--success-color); color: white; border: none; border-radius: 8px; padding: 6px 12px; font-size: 0.85rem;">
                                        <i class="fas fa-eye"></i> التفاصيل
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
