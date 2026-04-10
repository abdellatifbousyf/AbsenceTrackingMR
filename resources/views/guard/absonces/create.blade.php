{{--
|============================================================================
| صفحة تسجيل الغياب اليومي
|============================================================================
| هذه الصفحة تسمح للحارس/الأستاذ بـ:
| 1. اختيار القسم
| 2. جلب قائمة التلاميذ تلقائياً
| 3. تحديد حالة كل تلميذ (حاضر/غائب/متأخر/مستأذن)
| 4. حفظ البيانات دون إعادة تحميل الصفحة (AJAX)
|============================================================================
--}}

@extends('layouts.app')  // استخدام القالب الرئيسي

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 text-primary">📝 تسجيل الحضور والغياب اليومي</h5>
    </div>
    <div class="card-body">

        {{--
        | نموذج التسجيل
        | ملاحظة: لا نستخدم action أو method لأننا سنرسل البيانات عبر JavaScript
        |--}}
        <form id="attendanceForm">
            @csrf  // رمز الحماية من هجمات CSRF

            {{--
            | الجزء 1: خيارات التصفية (القسم، التاريخ، نوع الحصة)
            |--}}
            <div class="row g-3 mb-4 bg-light p-3 rounded">

                {{-- حقل اختيار القسم --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">اختر القسم</label>
                    <select name="class_id" id="classSelect" class="form-select" required>
                        <option value="">-- جاري التحميل --</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}">
                                {{ $cls->name }} ({{ $cls->level }})
                            </option>
                        @endforeach
                    </select>
                    {{--
                    | ملاحظة:
                    | - name="class_id": اسم الحقل يُرسل للسيرفر
                    | - id="classSelect": معرف JavaScript للتعامل مع الحقل
                    | - required: الحقل إجباري
                    |--}}
                </div>

                {{-- حقل التاريخ --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">التاريخ</label>
                    <input type="date"
                           name="absence_date"
                           class="form-control"
                           value="{{ date('Y-m-d') }}"  // التاريخ الحالي كقيمة افتراضية
                           required>
                </div>

                {{-- حقل نوع الحصة --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">نوع الحصة</label>
                    <select name="type" class="form-select">
                        <option value="daily">دوام كامل</option>
                        <option value="session">حصة دراسية</option>
                    </select>
                </div>
            </div>

            {{--
            | الجزء 2: جدول التلاميذ
            | ملاحظة: مخفي في البداية (display:none) ويظهر بعد اختيار القسم
            |--}}
            <div id="studentsTableWrapper" style="display:none;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="40%">اسم التلميذ</th>
                                <th class="text-center">🟢 حاضر</th>
                                <th class="text-center">🔴 غائب</th>
                                <th class="text-center">🟡 متأخر</th>
                                <th class="text-center">🔵 مستأذن</th>
                            </tr>
                        </thead>
                        <tbody id="studentsBody">
                            {{--
                            | ملاحظة:
                            | هذا الجزء يُملأ ديناميكياً بواسطة JavaScript
                            | عند اختيار قسم، نرسل طلب AJAX لجلب التلاميذ
                            |--}}
                        </tbody>
                    </table>
                </div>
            </div>

            {{--
            | الجزء 3: أزرار التحكم
            |--}}
            <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3">

                {{-- زر تحديد الكل كـ "حاضر" --}}
                <button type="button"
                        class="btn btn-outline-secondary"
                        onclick="selectAll('present')">
                    تحديد الكل: حاضر
                </button>

                {{-- زر الحفظ --}}
                <button type="submit"
                        class="btn btn-success px-5"
                        id="saveBtn"
                        disabled>  // معطل في البداية حتى يتم اختيار قسم
                    💾 حفظ السجل
                </button>
            </div>

            {{-- منطقة عرض رسائل النجاح/الخطأ --}}
            <div id="feedback" class="mt-3"></div>
        </form>
    </div>
</div>

{{--
|============================================================================
| JavaScript: التفاعل الديناميكي مع الصفحة
|============================================================================
| الوظائف:
| 1. جلب قائمة التلاميذ عند اختيار قسم
| 2. عرض التلاميذ في جدول مع خيارات الحالة
| 3. إرسال البيانات للسيرفر دون إعادة تحميل الصفحة
|============================================================================
--}}
@push('scripts')
<script>
/**
 * الوظيفة 1: الاستماع لتغيير القسم
 * عند اختيار قسم جديد، نرسل طلب AJAX لجلب التلاميذ
 */
document.getElementById('classSelect').addEventListener('change', function() {

    // 1️⃣ جلب معرف القسم المختار
    const classId = this.value;

    // 2️⃣ الحصول على عناصر DOM للتحكم فيها
    const wrapper = document.getElementById('studentsTableWrapper');
    const tbody = document.getElementById('studentsBody');
    const saveBtn = document.getElementById('saveBtn');

    // 3️⃣ إذا لم يتم اختيار قسم → إخفاء الجدول
    if(!classId) {
        wrapper.style.display = 'none';
        saveBtn.disabled = true;
        return;
    }

    // 4️⃣ عرض رسالة "جاري التحميل..."
    tbody.innerHTML = '<tr><td colspan="5" class="text-center">جاري جلب قائمة التلاميذ...</td></tr>';
    wrapper.style.display = 'block';

    // 5️⃣ إرسال طلب AJAX لجلب التلاميذ
    // fetch(): دالة JavaScript حديثة لإرسال طلبات HTTP
    fetch(`/api/classes/${classId}/students`)
        .then(res => res.json())  // تحويل الاستجابة لـ JSON
        .then(students => {

            // 6️⃣ تفريغ الجدول
            tbody.innerHTML = '';

            // 7️⃣ التحقق من وجود تلاميذ
            if(students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">لا يوجد تلاميذ في هذا القسم</td></tr>';
                saveBtn.disabled = true;
                return;
            }

            // 8️⃣ إنشاء صف لكل تلميذ
            students.forEach(st => {
                tbody.innerHTML += `
                    <tr>
                        <td class="fw-bold">${st.name}</td>
                        <td class="text-center">
                            <input type="radio"
                                   name="status[${st.id}]"
                                   value="present"
                                   checked>  // "حاضر" كحالة افتراضية
                        </td>
                        <td class="text-center">
                            <input type="radio"
                                   name="status[${st.id}]"
                                   value="absent">
                        </td>
                        <td class="text-center">
                            <input type="radio"
                                   name="status[${st.id}]"
                                   value="late">
                        </td>
                        <td class="text-center">
                            <input type="radio"
                                   name="status[${st.id}]"
                                   value="excused">
                        </td>
                    </tr>`;
            });

            // 9️⃣ تفعيل زر الحفظ
            saveBtn.disabled = false;
        })
        .catch(err => {
            // 🔟 في حالة حدوث خطأ
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">فشل جلب البيانات</td></tr>';
            console.error(err);
        });
});

/**
 * الوظيفة 2: تحديد حالة "حاضر" لجميع التلاميذ
 * @param {string} status - الحالة المراد تحديدها
 */
function selectAll(status) {
    // البحث عن جميع أزرار الاختيار (radio buttons)
    document.querySelectorAll('#studentsBody input[type="radio"]').forEach(radio => {
        // إذا كانت قيمة الزر تطابق الحالة المطلوبة → حددها
        if(radio.value === status) radio.checked = true;
    });
}

/**
 * الوظيفة 3: إرسال النموذج وحفظ البيانات
 */
document.getElementById('attendanceForm').addEventListener('submit', function(e) {

    // منع السلوك الافتراضي (إعادة تحميل الصفحة)
    e.preventDefault();

    // الحصول على العناصر
    const btn = document.getElementById('saveBtn');
    const feedback = document.getElementById('feedback');

    // حفظ النص الأصلي للزر
    const originalBtnText = btn.innerHTML;

    // تعطيل الزر وعرض "جاري الحفظ..."
    btn.disabled = true;
    btn.innerHTML = '⏳ جاري الحفظ...';
    feedback.innerHTML = '';

    /**
     * إرسال البيانات للسيرفر باستخدام Fetch API
     * method: 'POST' - نوع الطلب
     * headers: رؤوس الطلب (CSRF Token + قبول JSON)
     * body: البيانات المرسلة (FormData)
     */
    fetch('{{ route("absences.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',  // رمز الحماية
            'Accept': 'application/json'           // قبول استجابة JSON
        },
        body: new FormData(this)  // تحويل النموذج لبيانات قابلة للإرسال
    })
    .then(res => res.json())  // تحويل الاستجابة لـ JSON
    .then(data => {

        // التحقق من نجاح العملية
        if(data.success) {
            // عرض رسالة نجاح
            feedback.innerHTML = `
                <div class="alert alert-success alert-dismissible fade show">
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
        } else {
            // عرض رسالة خطأ
            feedback.innerHTML = `
                <div class="alert alert-danger">
                    ${data.message}
                </div>`;
        }
    })
    .catch(err => {
        // في حالة فشل الاتصال
        feedback.innerHTML = `
            <div class="alert alert-danger">
                ⚠️ خطأ في الاتصال بالخادم
            </div>`;
        console.error(err);
    })
    .finally(() => {
        // استعادة الزر لحالته الأصلية (يُنفذ دائماً سواء نجح أو فشل)
        btn.disabled = false;
        btn.innerHTML = originalBtnText;
    });
});
</script>
@endpush
@endsection
