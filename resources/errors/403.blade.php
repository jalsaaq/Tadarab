<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ app()->getLocale() === 'ar' ? 'قيد المراجعة | Tadarab' : 'Pending Approval | Tadarab' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-image: url("{{ asset('images/login-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

@php
    $user = auth()->user();
    $isPending = $user && $user->trainee && $user->trainee->status === 'Pending';
@endphp

<div class="w-full max-w-md space-y-8">
    <div class="flex justify-center">
        <img src="{{ asset('images/1.png') }}" alt="Tadarab Logo" class="h-16 drop-shadow-md">
    </div>

    <div class="bg-white/95 backdrop-blur-sm px-8 py-10 shadow-xl sm:rounded-2xl border border-gray-100 text-center">
        
        @if($isPending)
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-50 mb-6">
                <svg class="h-8 w-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ app()->getLocale() === 'ar' ? 'حسابك قيد المراجعة' : 'Account Pending Approval' }}
            </h2>
            
            <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                {{ app()->getLocale() === 'ar' 
                    ? 'تم استلام طلبك بنجاح! يرجى الانتظار حتى يقوم فريق إدارة التدريب بمراجعة حسابك وتعيينك في القسم المناسب.' 
                    : 'Your application has been received! Please wait for the training management team to review your account and assign your department.' }}
            </p>
            
            <div class="bg-gray-50 rounded-xl p-4 mb-8 text-sm text-gray-600 border border-gray-100">
                <span class="block mb-1 font-semibold text-gray-700">
                    {{ app()->getLocale() === 'ar' ? 'للتواصل أو الاستفسار:' : 'For support contact:' }}
                </span>
                <a href="mailto:admin@example.com" class="text-[#005952] font-bold hover:underline">
                    admin@example.com
                </a>
            </div>
        @else
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-6">
                <svg class="h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                403 | {{ app()->getLocale() === 'ar' ? 'غير مصرح' : 'Forbidden' }}
            </h2>
            
            <p class="text-gray-600 mb-8 leading-relaxed text-sm">
                {{ app()->getLocale() === 'ar' ? 'عذراً، ليس لديك صلاحية للوصول إلى هذه الصفحة.' : 'Sorry, you do not have permission to access this page.' }}
            </p>
        @endif

        <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
            @csrf
            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#005952] hover:bg-[#004d47] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#005952] transition-colors">
                {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج والعودة' : 'Sign Out & Return' }}
            </button>
        </form>
    </div>
</div>

</body>
</html>