@extends('layouts.app')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="card text-white bg-dark p-3 text-center"><h5>👥 إجمالي المستخدمين</h5><h2>{{ $totalUsers }}</h2></div></div>
    <div class="col-md-3"><div class="card text-white bg-danger p-3 text-center"><h5>📉 غائبون اليوم</h5><h2>{{ $todayAbsences }}</h2></div></div>
    <div class="col-md-3"><div class="card text-white bg-warning p-3 text-center"><h5>⏳ متأخرون</h5><h2>{{ $todayLates }}</h2></div></div>
    <div class="col-md-3"><div class="card text-white bg-success p-3 text-center"><h5>✅ حاضر</h5><h2>{{ $todayPresent }}</h2></div></div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">📋 أحدث تسجيلات الغياب</h5>
        <a href="{{ route('director.users') }}" class="btn btn-sm btn-outline-primary">إدارة المستخدمين</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>الاسم</th><th>القسم</th><th>الحالة</th><th>التاريخ</th><th>المسجّل</th></tr></thead>
            <tbody>
                @forelse($latestAbsences as $abs)
                    <tr>
                        <td>{{ $abs->user->name }}</td>
                        <td>{{ $abs->class->name ?? '-' }}</td>
                        <td><span class="badge bg-{{ $abs->status === 'absent' ? 'danger' : ($abs->status === 'late' ? 'warning' : 'success') }}">{{ $abs->status }}</span></td>
                        <td>{{ $abs->absence_date }}</td>
                        <td>{{ $abs->recorder->name ?? 'نظام' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3 text-muted">لا توجد سجلات بعد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
