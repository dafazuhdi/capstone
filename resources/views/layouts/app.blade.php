@props(['role' => 'mahasiswa', 'title' => 'Sistem Informasi Laboratorium Praktikum', 'active' => ''])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#f6f8fc]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - SI Laboratorium UTM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ nav: false }" @keydown.escape.window="nav = false" class="h-full font-sans antialiased text-[#172033] bg-[#f6f8fc] selection:bg-[#1d4ed8] selection:text-white flex overflow-hidden">
    
    <!-- Overlay sidebar (mobile) -->
    <div x-show="nav" x-cloak @click="nav = false" class="fixed inset-0 bg-black/40 z-20 lg:hidden"></div>

    <!-- Sidebar Navigation Shell -->
    <x-sidebar :role="$role" :active="$active" />

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <!-- Topbar -->
        <x-topbar :role="$role" :title="$title" />

        <!-- Page Main Slot -->
        <main class="flex-1 p-6 sm:p-8 max-w-7xl w-full mx-auto">
            @include('partials.flash')
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <!-- Global Profile & Reset Password Modal -->
    <x-profile-modal />

</body>
</html>
