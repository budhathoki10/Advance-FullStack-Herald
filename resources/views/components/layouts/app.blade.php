@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }} | Training Institute</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white font-[Arial] text-gray-900">
<x-navbar />
<main class="mx-auto w-full max-w-[960px] flex-1 p-4 sm:p-6">
<x-alert />
{{ $slot }}

   </main>
    <x-footer />
    @stack('scripts')
</body>
</html>
