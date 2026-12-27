@props(['title', 'script' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Habit Tracker</title>
    <link rel="stylesheet" href="/css/app.css">
    <link rel="stylesheet" href="/css/habits.css">
    <link rel="stylesheet" href="/css/habit.css">
    <script type="module" src="/js/forms.js"></script>
    @if ($script)
        <script type="module" src="{{ $script }}"></script>
    @endif
</head>
<body>
    {{ $slot }}
</body>
</html>
