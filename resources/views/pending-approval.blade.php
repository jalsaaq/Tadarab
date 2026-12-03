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
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">

<div class="w-full max-w-md space-y-6">
    <div class="flex justify-center">
        <img src="{{ asset('images/1.png') }}" alt="Tadarab Logo" class="h-16 drop-shadow-md">
    </div>

    <div class="bg-white/95 backdrop-blur-sm px-8 py-8 shadow-xl sm:rounded-2xl border border-gray-100 text-center">
        
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-50 mb-5 border border-yellow-100">
            <svg class="h-8 w-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-3">
            {{ app()->getLocale() === 'ar' ? 'حسابك قيد المراجعة' : 'Account Pending Approval' }}
        </h2>
        
        <p class="text-gray-600 mb-5 leading-relaxed text-sm">
            {{ app()->getLocale() === 'ar' 
                ? 'تم إنشاء حسابك بنجاح! يرجى الانتظار حتى يقوم المشرف بمراجعة طلبك وتفعيل حسابك للدخول إلى النظام.' 
                : 'Your account has been successfully created! Please wait for a supervisor to review your request and activate your account.' }}
        </p>
        
        <div class="bg-gray-50 rounded-xl p-3 mb-6 text-sm text-gray-600 border border-gray-200">
            <span class="block mb-1 font-semibold text-gray-700">
                {{ app()->getLocale() === 'ar' ? 'للتواصل أو الاستفسار:' : 'For support contact:' }}
            </span>
            <a href="mailto:admin@example.com" class="text-[#005952] font-bold hover:underline">
                admin@example.com
            </a>
        </div>

        <form method="POST" action="{{ route('pending.logout') }}">
            @csrf
            <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#005952] hover:bg-[#004d47] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#005952] transition-colors">
                {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج والعودة' : 'Sign Out & Return' }}
            </button>
        </form>

        <div style="margin-top: 1.25rem; display: flex; justify-content: center;">
            @if(app()->getLocale() === "ar")
                <a href="{{ url('set-lang') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#005952'; this.style.color='#005952'; this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.borderColor='#d1d5db'; this.style.color='#4b5563'; this.style.backgroundColor='#ffffff'" dir="ltr">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                    English
                </a>
            @else
                <a href="{{ url('set-lang') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.5rem 1.25rem; background-color: #ffffff; border: 1px solid #d1d5db; border-radius: 9999px; color: #4b5563; font-weight: 700; font-size: 0.75rem; text-decoration: none; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); transition: all 0.2s;" onmouseover="this.style.borderColor='#005952'; this.style.color='#005952'; this.style.backgroundColor='#f3f4f6'" onmouseout="this.style.borderColor='#d1d5db'; this.style.color='#4b5563'; this.style.backgroundColor='#ffffff'" dir="rtl">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path></svg>
                    العربية
                </a>
            @endif
        </div>

    </div>
</div>

</body>
</html>