<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz Builder AI')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 24px; }
        .container { max-width: 1024px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; }
        .grid { display: grid; gap: 16px; grid-template-columns: repeat(2, 1fr); }
        .card { border: 1px solid #dde3f0; border-radius: 10px; padding: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccd6eb; border-radius: 8px; }
        button { border: 0; border-radius: 8px; padding: 10px 14px; cursor: pointer; }
        .btn-primary { background: #2f65ff; color: #fff; }
        .btn-secondary { background: #eef2ff; color: #1f3c8f; }
        .actions { display: flex; gap: 8px; margin-top: 16px; }
        .question-item { margin-top: 12px; border-top: 1px dashed #ccd6eb; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
