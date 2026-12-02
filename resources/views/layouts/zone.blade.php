<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        @include('partials.seo')
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300..700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    </head>
    <body class="xu-site bg-white text-black font-sans antialiased">
        @php
            $contactData = App\Models\Contact::first();
        @endphp

        @include('partials.public.toast')
        @include('partials.zona.header', ['contactData' => $contactData])

        @auth('cliente')
        @endauth

        <main data-animar class="min-h-[calc(100vh-72px)] min-[76.25rem]:min-h-[calc(100vh-150px)]">
            {{ $slot }}
        </main>

        @include('partials.public.whatsapp', ['contactData' => $contactData])

        @livewire('footer')

        @livewireScripts
    </body>
</html>
