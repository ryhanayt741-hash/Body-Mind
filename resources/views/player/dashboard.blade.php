@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- ترحيب --}}
    <div class="row mb-4">
        <div class="col-12">
            <h3 style="color: #1a1a2e;">
                مرحباً، {{ auth()->user()->first_name }}! 💪
            </h3>
            <p style="color: #666;">هلق نبدأ تدريبك اليوم؟</p>
        </div>
    </div>

    {{-- بطاقات إحصائيات --}}
    <div class="row mb-4">

        {{-- المحفظة --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #e94560; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">رصيد المحفظة</p>
                            <h4>$0.00</h4>
                        </div>
                        <i class="fas fa-wallet fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- التمارين --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #0f3460; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">تمارين اليوم</p>
                            <h4>0</h4>
                        </div>
                        <i class="fas fa-dumbbell fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- النقاط --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #16213e; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">نقاطي</p>
                            <h4>0</h4>
                        </div>
                        <i class="fas fa-star fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- الاشتراك --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #533483; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">اشتراكي</p>
                            <h4>غير مشترك</h4>
                        </div>
                        <i class="fas fa-id-card fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- قسم سريع --}}
    <div class="row">

        {{-- آخر التمارين --}}
        <div class="col-md-6 mb-3">
            <div class="card" style="border-radius: 15px;">
                <div class="card-header" style="background-color: #1a1a2e; color: white; border-radius: 15px 15px 0 0;">
                    <i class="fas fa-dumbbell"></i> تمارين اليوم
                </div>
                <div class="card-body text-center text-muted">
                    <i class="fas fa-clipboard-list fa-3x mb-3 opacity-25"></i>
                    <p>ما في خطة تدريبية لسا</p>
                </div>
            </div>
        </div>

        {{-- آخر المعاملات --}}
        <div class="col-md-6 mb-3">
            <div class="card" style="border-radius: 15px;">
                <div class="card-header" style="background-color: #1a1a2e; color: white; border-radius: 15px 15px 0 0;">
                    <i class="fas fa-history"></i> آخر المعاملات
                </div>
                <div class="card-body text-center text-muted">
                    <i class="fas fa-wallet fa-3x mb-3 opacity-25"></i>
                    <p>ما في معاملات لسا</p>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
