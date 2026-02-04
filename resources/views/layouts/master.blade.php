<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body { margin: 0; font-family: Arial; }
        .content { min-height: 80vh; padding: 20px; }
        footer { background: #ddd; text-align: center; padding: 10px; position: relative; bottom: 0; width: 100%; }
    </style>
</head>
<body>

@include('partials.navbar')
@include('partials.sidebar')



    <div class="content">
        @yield('content')
    </div>

    @include('partials.footer')

</body>
</html>
