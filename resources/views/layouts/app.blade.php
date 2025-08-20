<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-surface">
    <main>
        <!-- Top Strip -->
        @include('layouts.partials.topstrip')
        
        <div id="main-wrapper" class="flex p-5 xl:pr-0">
            <!-- Sidebar -->
            @include('layouts.partials.sidebar')
            
            <div class="w-full page-wrapper xl:px-6 px-0">
                <!-- Header -->
                @include('layouts.partials.header')
                
                <!-- Main Content -->
                <main class="h-full max-w-full">
                    <div class="container full-container p-0 flex flex-col gap-6">
                        @yield('content')
                        
                        <!-- Footer -->
                        @include('layouts.partials.footer')
                    </div>
                </main>
            </div>
        </div>
    </main>
    
    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/simplebar/6.2.5/simplebar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@preline/dropdown@2.0.0/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@preline/overlay@2.0.0/index.js"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    
    @stack('scripts')
</body>
</html>