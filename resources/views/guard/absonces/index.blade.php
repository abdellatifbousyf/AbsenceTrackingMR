@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white"><h5 class="mb-0">📋 سجل حضوري</h5></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>التاريخ</th><th>الحالة</th><th>المبرر</th><th>المسجّل</th></tr></thead>
                    <tbody>
                        @forelse($absences as $abs)
                        <tr>
                            <td>{{ $abs->absence_date }}</td>
                            <td><span class="badge bg-{{ $abs->status === 'absent' ? 'danger' : ($abs->status === 'late' ? 'warning' : 'success') }}">{{ $abs->status }}</span></td>
                            <td>{{ $abs->excuse_status ?? 'غير مرفوع' }}</td>
                            <td>{{ $abs->recorder->name ?? 'النظام' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-3">سجل نظيف ✅</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">📤 رفع مبرر الغياب</h5></div>
            <div class="card-body">
                <form id="excuseForm">
                    @csrf
                    <input type="hidden" name="absence_id" id="excuseAbsenceId">
                    <div class="mb-3">
                        <label class="form-label">اختر يوم الغياب</label>
                        <select class="form-select" id="absenceSelect" required>
                            @foreach($absences->where('status','absent') as $abs)
                                <option value="{{ $abs->id }}">{{ $abs->absence_date }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الملف (صورة/PDF)</label>
                        <input type="file" name="file" class="form-control" accept=".jpg,.png,.pdf" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظة</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">إرسال المبرر</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('absenceSelect').addEventListener('change', e => document.getElementById('excuseAbsenceId').value = e.target.value);

document.getElementById('excuseForm').addEventListener('submit', function(e){
    e.preventDefault();
    const fd = new FormData(this);
    fetch('{{ route("student.excuse.store") }}', { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}, body:fd })
        .then(r=>r.json()).then(d=>{
            alert(d.success ? 'تم رفع المبرر بنجاح ✅' : d.message || 'فشل الرفع ❌');
            if(d.success) location.reload();
        });
});
</script>
@endpush
@endsection
