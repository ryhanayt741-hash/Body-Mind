@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- ترحيب --}}
    <div class="row mb-4">
        <div class="col-12">
            <h3 style="color: #1a1a2e;">
                مرحباً، {{ auth()->user()->first_name }}! 👑
            </h3>
            <p style="color: #666;">لوحة تحكم المدير</p>
        </div>
    </div>

    {{-- بطاقات إحصائيات --}}
    <div class="row mb-4">

        {{-- عدد المستخدمين --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #e94560; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">المستخدمين</p>
                            <h4>0</h4>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- عدد المدربين --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #0f3460; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">المدربين</p>
                            <h4>0</h4>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- عدد اللاعبين --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #16213e; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">اللاعبين</p>
                            <h4>0</h4>
                        </div>
                        <i class="fas fa-running fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- إجمالي المعاملات --}}
        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background-color: #533483; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1">إجمالي المعاملات</p>
                            <h4>$0.00</h4>
                        </div>
                        <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- قسم سريع --}}
    <div class="row">

        {{-- آخر المستخدمين --}}
        <div class="col-md-6 mb-3">
            <div class="card" style="border-radius: 15px;">
                <div class="card-header" style="background-color: #1a1a2e; color: white; border-radius: 15px 15px 0 0;">
                    <i class="fas fa-users"></i> آخر المستخدمين
                </div>
                <div class="card-body text-center text-muted">
                    <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                    <p>ما في مستخدمين لسا</p>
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
