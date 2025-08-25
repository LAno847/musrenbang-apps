<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @hasSection('title')
            @yield('title') - e-Musrenbang
        @else
            e-Musrenbang
        @endif
    </title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    {{-- Icon --}}
    <link rel="icon" href="{{ asset('assets/image/logo-batu.png') }}" type="image/x-icon">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    {{-- Icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">



    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    @yield('content')
    
    {{-- Global Flash Message Handler --}}
    @if(session('success') || session('error') || session('warning') || session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Pastikan Alert tersedia secara global
                if (typeof window.Alert !== 'undefined') {
                    @if(session('success'))
                        Alert.show({ type: 'success', message: '{{ session('success') }}', timeout: 4000 });
                    @endif
                    @if(session('error'))
                        Alert.show({ type: 'error', message: '{{ session('error') }}', timeout: 4000 });
                    @endif
                    @if(session('warning'))
                        Alert.show({ type: 'warning', message: '{{ session('warning') }}', timeout: 4000 });
                    @endif
                    @if(session('info'))
                        Alert.show({ type: 'info', message: '{{ session('info') }}', timeout: 4000 });
                    @endif
                }
            });
        </script>
    @endif
    
    @stack('scripts')
</body>

</html>
