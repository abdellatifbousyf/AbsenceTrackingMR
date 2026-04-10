@extends('layouts.app')
@section('content')
<div class="alert alert-info">👋 مرحباً بك أيها التلميذ</div>
<div class="card p-4">
    <h5>📊 ملخص حضورك</h5>
    <ul class="list-group list-group-flush mt-3">
        <li class="list-group-item d-flex justify-content-between">
            <span>🟢 أيام الحضور</span>
            <span class="badge bg-success">{{ auth()->user()->absences()->where('status','present')->count() }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
            <span>🔴 أيام الغياب</span>
            <span class="badge bg-danger">{{ auth()->user()->absences()->where('status','absent')->count() }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between">
            <span>🟡 أيام التأخر</span>
            <span class="badge bg-warning text-dark">{{ auth()->user()->absences()->where('status','late')->count() }}</span>
        </li>
    </ul>
    <a href="{{ route('student.absences') }}" class="btn btn-primary mt-3">عرض السجل الكامل</a>
</div>
@endsection
