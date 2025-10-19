@extends('layouts.app')

@section('title', 'تفاصيل الأمين الشرعي - نظام الأمناء الشرعيين')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('notaries.index') }}" style="color: var(--primary-light); text-decoration: none;">الأمناء</a>
    </li>
    <li class="breadcrumb-item active">تفاصيل الأمين</li>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-content">
            <h1>
                {{ $notary->first_name }} {{ $notary->second_name }} {{ $notary->third_name }} 
                @if($notary->fourth_name) {{ $notary->fourth_name }} @endif
                {{ $notary->family_name }}
            </h1>
            <p>أمين شرعي معتمد</p>
            <div class="mt-3">
                @if($notary->license_expiry_date && $notary->license_expiry_date > now())
                    <span class="badge" style="background: var(--success-color); color: white; padding: 8px 16px; font-size: 0.9rem;">
                        <i class="fas fa-check-circle"></i> ترخيص ساري
                    </span>
                @else
                    <span class="badge" style="background: var(--danger-color); color: white; padding: 8px 16px; font-size: 0.9rem;">
                        <i class="fas fa-exclamation-triangle"></i> ترخيص منتهي
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Personal Information -->
        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-user"></i> المعلومات الشخصية</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label">الاسم الأول:</span>
                        <span class="info-value">{{ $notary->first_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">اسم الأب:</span>
                        <span class="info-value">{{ $notary->second_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">اسم الجد:</span>
                        <span class="info-value">{{ $notary->third_name }}</span>
                    </div>
                    @if($notary->fourth_name)
                    <div class="info-item">
                        <span class="info-label">الاسم الرابع:</span>
                        <span class="info-value">{{ $notary->fourth_name }}</span>
                    </div>
                    @endif
                    <div class="info-item">
                        <span class="info-label">اللقب:</span>
                        <span class="info-value">{{ $notary->family_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">محل الميلاد:</span>
                        <span class="info-value">{{ $notary->birth_place }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">تاريخ الميلاد:</span>
                        <span class="info-value">{{ $notary->birth_date ? \Carbon\Carbon::parse($notary->birth_date)->format('Y/m/d') : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Identity Information -->
        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--info-color), #0891b2); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-id-card"></i> بيانات الهوية</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label">نوع الهوية:</span>
                        <span class="info-value">{{ $notary->id_type }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">رقم الهوية:</span>
                        <span class="info-value" style="font-family: monospace; background: #f8fafc; padding: 4px 8px; border-radius: 4px;">{{ $notary->id_number }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">تاريخ الإصدار:</span>
                        <span class="info-value">{{ $notary->id_issue_date ? date('Y/m/d', strtotime($notary->id_issue_date)) : '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">جهة الإصدار:</span>
                        <span class="info-value">{{ $notary->id_issue_place }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Professional Information -->
        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--success-color), #059669); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-briefcase"></i> المعلومات المهنية</h5>
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <span class="info-label">العمل:</span>
                        <span class="info-value">{{ $notary->job }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">جهة العمل:</span>
                        <span class="info-value">{{ $notary->workplace }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">المؤهل:</span>
                        <span class="info-value">
                            <span class="badge" style="background: var(--danger-color); color: white; padding: 6px 10px; border-radius: 6px;">{{ $notary->qualification }}</span>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">العنوان:</span>
                        <span class="info-value">{{ $notary->address }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">رقم الهاتف:</span>
                        <span class="info-value">{{ $notary->phone_number ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Coverage Area -->
        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--warning-color), #d97706); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-map-marked-alt"></i> منطقة الاختصاص</h5>
                </div>
                <div class="card-body">
                    <div class="alert" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 12px;">
                        <h6 style="color: var(--warning-color); font-weight: 600;"><i class="fas fa-location-dot"></i> عزلة/منطقة:</h6>
                        <p class="mb-2" style="font-weight: 500;">{{ $notary->districts_coverage }}</p>
                    </div>
                    <div class="alert" style="background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.3); border-radius: 12px;">
                        <h6 style="color: var(--info-color); font-weight: 600;"><i class="fas fa-mosque"></i> القرى والمناطق:</h6>
                        <p class="mb-0" style="font-weight: 500;">{{ $notary->villages_coverage }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents -->
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, var(--secondary-color), #475569); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-file-contract"></i> القرار الوزاري</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <strong style="color: var(--primary-color);">رقم القرار:</strong><br>
                            <span class="badge" style="background: var(--primary-light); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->ministerial_decision_number }}</span>
                        </div>
                        <div class="col-6">
                            <strong style="color: var(--primary-color);">تاريخ القرار:</strong><br>
                            <span class="badge" style="background: var(--info-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->decision_date ? date('Y/m/d', strtotime($notary->decision_date)) : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, #1f2937, #111827); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-certificate"></i> بطاقة الترخيص</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <strong style="color: var(--primary-color);">رقم البطاقة:</strong><br>
                            <span class="badge" style="background: var(--success-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->license_card_number ?? '-' }}</span>
                        </div>
                        <div class="col-6">
                            <strong style="color: var(--primary-color);">تاريخ الإصدار:</strong><br>
                            <span class="badge" style="background: var(--warning-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->license_date ? date('Y/m/d', strtotime($notary->license_date)) : '-' }}</span>
                        </div>
                    </div>
                    @if($notary->license_expiry_date)
                    <div class="mt-3">
                        <strong style="color: var(--primary-color);">تاريخ الانتهاء:</strong><br>
                        <span class="badge" style="background: var(--danger-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ date('Y/m/d', strtotime($notary->license_expiry_date)) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($notary->electronic_card_number)
    <div class="row">
        <div class="col-12">
            <div class="card mb-4" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-header" style="background: linear-gradient(135deg, #9b59b6, #8e44ad); color: white; border-radius: 16px 16px 0 0; border: none;">
                    <h5 class="mb-0"><i class="fas fa-credit-card"></i> البطاقة الإلكترونية</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong style="color: var(--primary-color);">رقم البطاقة:</strong><br>
                            <span class="badge" style="background: var(--primary-light); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->electronic_card_number }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: var(--primary-color);">تاريخ الإصدار:</strong><br>
                            <span class="badge" style="background: var(--success-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->electronic_card_issue_date ? date('Y/m/d', strtotime($notary->electronic_card_issue_date)) : '-' }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong style="color: var(--primary-color);">تاريخ الانتهاء:</strong><br>
                            <span class="badge" style="background: var(--danger-color); color: white; padding: 8px 12px; border-radius: 8px; font-size: 0.9rem;">{{ $notary->electronic_card_expiry_date ? date('Y/m/d', strtotime($notary->electronic_card_expiry_date)) : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: var(--card-shadow);">
                <div class="card-body text-center" style="padding: 30px;">
                    <a href="{{ route('notaries.index') }}" class="btn me-2" style="background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 600; font-size: 1rem;">
                        <i class="fas fa-arrow-right"></i> العودة إلى القائمة
                    </a>
                    <button class="btn me-2" style="background: linear-gradient(135deg, var(--success-color), #059669); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 600; font-size: 1rem;" onclick="window.print()">
                        <i class="fas fa-print"></i> طباعة
                    </button>
                    <button class="btn" style="background: linear-gradient(135deg, var(--warning-color), #d97706); color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 600; font-size: 1rem;" onclick="showComingSoon()">
                        <i class="fas fa-edit"></i> تعديل
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            font-size: 0.9rem;
        }
        .info-value {
            color: var(--primary-color);
            text-align: right;
            font-weight: 500;
        }
    </style>
@endsection
