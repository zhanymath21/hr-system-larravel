<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(30px, -30px) scale(1.05);
            }
        }

        @keyframes float2 {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(-30px, 30px) scale(1.05);
            }
        }

        @keyframes float3 {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(20px, 20px) scale(1.1);
            }
        }

        .animate-float {
            animation: float 8s ease-in-out infinite;
        }

        .animate-float2 {
            animation: float2 10s ease-in-out infinite;
        }

        .animate-float3 {
            animation: float3 12s ease-in-out infinite;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.6s ease-out both;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden bg-slate-950 px-4 py-12">

        <!-- Animated gradient blobs -->
        <div class="pointer-events-none absolute inset-0">
            <div
                class="animate-float absolute -top-40 -left-40 h-[32rem] w-[32rem] rounded-full bg-indigo-600/30 blur-3xl">
            </div>
            <div
                class="animate-float2 absolute -bottom-40 -right-40 h-[32rem] w-[32rem] rounded-full bg-purple-600/30 blur-3xl">
            </div>
            <div
                class="animate-float3 absolute top-1/2 left-1/2 h-[28rem] w-[28rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-pink-600/20 blur-3xl">
            </div>
        </div>

        <!-- Subtle grid overlay -->
        <div class="pointer-events-none absolute inset-0 opacity-[0.03]"
            style="background-image: linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px); background-size: 60px 60px;">
        </div>

        <!-- Card -->
        <div class="animate-fade-up relative w-full max-w-md">
            <div
                class="rounded-3xl border border-white/10 bg-white/[0.06] p-8 shadow-2xl shadow-black/50 backdrop-blur-2xl sm:p-10">
                {{ $slot }}
            </div>

            <p class="mt-8 text-center text-xs text-white/40">
                &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>
