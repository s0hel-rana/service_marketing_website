<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>GenZ Marketing</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="flex items-center justify-center min-h-screen px-4 bg-gray-100">
            <div class="grid items-center w-full max-w-6xl grid-cols-1 gap-8 md:grid-cols-2">
                <!-- LEFT SIDE -->
                <div class="flex justify-center md:justify-start">
                    <img src="{{ asset('assets/images/icons/tri.png') }}" alt="">
                </div>

                <!-- RIGHT SIDE -->
                <div class="flex flex-col items-center md:items-start">
                    <a href="/" class="mb-6">
                        <img
                            width="320"
                            height="100"
                            src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : 'No Image' }}"
                            alt=""
                        >
                    </a>
                    <div class="w-full px-6 py-4 bg-white shadow-md sm:max-w-md dark:bg-gray-800 sm:rounded-lg">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
