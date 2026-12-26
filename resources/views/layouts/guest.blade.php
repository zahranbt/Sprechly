<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SprechlyID') }} | Platform Belajar Bahasa AI</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=source-sans-3:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .auth-container {
            background-color: #f8fafc;
        }
        .auth-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            box-shadow: 0 14px 28px rgba(27, 51, 88, 0.08);
            animation: authFadeIn 280ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes authFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-input {
            width: 100%;
            min-height: 44px;
            padding: 0.625rem 1rem;
            border-radius: 999px;
            border: 1px solid #cbd5e1;
            font-size: 0.875rem;
            line-height: 1.25rem;
            color: #0f172a;
            background-color: #ffffff;
            transition: border-color 180ms ease, box-shadow 180ms ease;
            outline: none;
        }
        .form-input:focus {
            border-color: #1b3358;
            box-shadow: 0 0 0 3px rgba(27, 51, 88, 0.14);
        }
        .form-input::placeholder {
            color: #94a3b8;
        }
        .form-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.375rem;
        }
        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 44px;
            padding: 0.75rem 1.25rem;
            border-radius: 999px;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #1b3358;
            border: 1px solid transparent;
            transition: background-color 180ms ease, transform 180ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 180ms ease;
            box-shadow: 0 6px 16px rgba(27, 51, 88, 0.14);
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #12223c;
        }
        .btn-submit:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body class="h-full antialiased text-slate-800 auth-container" style="font-family: 'Source Sans 3', 'Helvetica Neue', Arial, sans-serif;">
    <div class="min-h-screen flex flex-col justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
        
        <!-- Header / Logo -->
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mt-6 sm:mt-10 mb-4 sm:mb-6">
            <a href="/" class="inline-flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.webp') }}" alt="Sprechly.id Logo" width="44" height="44" style="width: 44px; height: 44px; object-fit: contain;" class="rounded-xl shadow-sm group-hover:scale-105 transition-transform duration-200" />
                <span class="text-2xl font-bold text-[#e5ad41] tracking-tight" style="font-family: 'Source Sans 3', sans-serif;">
                    Sprechly.id
                </span>
            </a>
        </div>

        <!-- Main Card -->
        <div class="sm:mx-auto sm:w-full sm:max-w-[440px] my-2">
            <div class="auth-card py-8 px-6 sm:px-9">
                {{ $slot }}
            </div>
            
            <div class="mt-6 text-center">
                <a href="/" class="text-xs text-slate-500 hover:text-slate-700 inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Halaman Utama
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-xs text-slate-400 mt-8 mb-4">
            &copy; {{ date('Y') }} SprechlyID. Platform Belajar Bahasa Berbasis AI.
        </div>

    </div>
</body>
</html>
