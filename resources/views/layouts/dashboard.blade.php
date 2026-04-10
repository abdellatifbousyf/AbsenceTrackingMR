@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
    <h3>جاري تحويلك إلى لوحة التحكم...</h3>
    <script>
        setTimeout(() => {
            window.location.href = "{{ route('dashboard.redirect') }}";
        }, 1000);
    </script>
</div>
@endsection
