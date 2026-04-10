<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AbsenceTrackingMR | مؤسسة مولاي رشيد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>body { background-color: #f8f9fa; }</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">مؤسسة مولاي رشيد</a>
            @auth
                <span class="navbar-text text-white ms-auto">
                    مرحباً، {{ auth()->user()->name }} | {{ auth()->user()->role === 'director' ? 'المدير' : (auth()->user()->role === 'guard' ? 'الحارس العام' : (auth()->user()->role === 'teacher' ? 'الأستاذ' : 'التلميذ')) }}
                </span>
            @endauth
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
