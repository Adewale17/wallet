<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MyWallet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-white-700 to-purple-600 text-white flex flex-col min-h-screen">

    @auth
        @if(auth()->user())
            @include('components.layouts.user.layout')
        @else
            @include('components.layouts.guest.layout')
        @endif
    @endauth

    @guest
        @include('components.layouts.guest.layout')
    @endguest

    @livewireScripts
    @stack('scripts')
</body>

</html>
