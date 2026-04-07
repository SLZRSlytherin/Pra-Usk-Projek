<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        
        <!-- Added Google Fonts for DSA-style strong typography -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- BUKUKIRI DSA-Inspired Aesthetic Overrides -->
        <style>
            :root {
                --buku-red: #EC1F27; /* Striking Socialist Red */
                --buku-black: #111111;
            }
            body {
                background-color: #ffffff;
            }
            /* Force sharp corners and bold borders on Breeze inputs to match activist design */
            input[type="text"],
            input[type="email"],
            input[type="password"],
            textarea {
                border-radius: 0 !important;
                border: 1px solid #d1d5db !important;
                box-shadow: none !important;
                transition: all 0.2s ease-in-out !important;
                background-color: #ffffff !important;
                padding: 0.75rem !important;
            }
            input[type="text"]:focus,
            input[type="email"]:focus,
            input[type="password"]:focus,
            textarea:focus {
                border-color: var(--buku-black) !important;
                box-shadow: 4px 4px 0px 0px var(--buku-red) !important;
                outline: none !important;
            }
            /* Primary Button Overrides (Targets x-primary-button) */
            button[type="submit"] {
                background-color: var(--buku-red) !important;
                color: white !important;
                border-radius: 0 !important;
                text-transform: uppercase !important;
                font-family: 'Montserrat', sans-serif !important;
                font-weight: 800 !important;
                letter-spacing: 0.05em !important;
                padding: 0.75rem 1.5rem !important;
                border: 2px solid transparent !important;
                transition: all 0.2s ease !important;
            }
            button[type="submit"]:hover,
            button[type="submit"]:focus {
                background-color: var(--buku-black) !important;
                border-color: var(--buku-black) !important;
                box-shadow: 4px 4px 0px 0px var(--buku-red) !important;
            }
            /* Checkbox styling */
            input[type="checkbox"] {
                border-radius: 0 !important;
                color: var(--buku-red) !important;
                border: 1px solid #9ca3af !important;
            }
            input[type="checkbox"]:focus {
                box-shadow: none !important;
                border-color: var(--buku-black) !important;
            }
            .font-heading {
                font-family: 'Montserrat', sans-serif;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased selection:bg-[#EC1F27] selection:text-white">
        <div class="min-h-screen flex flex-col md:flex-row bg-[#f4f4f4]">
            
            <!-- Left Panel: Branding / Aesthetic Banner (DSA Red Vibe) -->
            <div class="md:w-5/12 lg:w-1/2 bg-[#EC1F27] text-white flex flex-col justify-between p-8 md:p-12 relative overflow-hidden hidden md:flex border-r-8 border-[#111111]">
                <!-- Subtle Texture -->
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 2px, transparent 2px); background-size: 30px 30px;"></div>

                <div class="relative z-10">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/bukulogo.png') }}" alt="BukuKiri" class="h-40 w-auto">
                    </a>
                    <div class="w-24 h-2 bg-[#111111] mt-6 mb-8"></div>
                    <p class="text-xl lg:text-2xl font-bold leading-tight max-w-sm font-heading">
                        SOLIDARITAS.<br>EDUKASI.<br>PEMBEBASAN.
                    </p>
                </div>

                <div class="relative z-10">
                    <p class="text-sm font-bold uppercase tracking-widest bg-[#111111] inline-block px-3 py-1">Demokrasi & Keadilan</p>
                </div>
            </div>

            <!-- Right Panel: Form Area -->
            <div class="w-full md:w-7/12 lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12 relative bg-white">
                <!-- Mobile Logo (Visible only on small screens) -->
                <div class="md:hidden mb-10 text-center w-full">
                    <a href="/" class="inline-flex items-center justify-center gap-3">
                        <x-application-logo class="w-10 h-10 fill-current text-[#EC1F27]" />
                        <h1 class="text-4xl font-black uppercase tracking-tighter font-heading leading-none text-[#EC1F27]">
                            BUKU<span class="text-[#111111]">KIRI.</span>
                        </h1>
                    </a>
                    <div class="w-16 h-1 bg-[#111111] mx-auto mt-4"></div>
                </div>

                <!-- Form Container -->
                <div class="w-full max-w-md">
                    <!-- Top Accent Line for Mobile -->
                    <div class="h-1 w-full bg-[#EC1F27] mb-8 md:hidden"></div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>