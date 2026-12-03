<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KursusKu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-info" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('staff'))
            <div class="alert alert-danger" role="alert">
                {{ $errors->first('staff') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
