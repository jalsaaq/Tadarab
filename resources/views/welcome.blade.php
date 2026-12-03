<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'ar' ? 'تدارب - نظام إدارة المتدربين' : 'Tadarab - Trainee Management System' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/1-removebg-preview.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Apply theme before first paint to avoid a flash of the wrong mode. -->
    <script>
        (function () {
            var theme = localStorage.getItem('tadarab-portal-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        /* Match Filament auth watermark. */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-image: url("{{ asset('images/login-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        /* Dark-mode watermark used by the Filament panels. */
        html.dark body::before {
            background-image: url("{{ asset('images/login_bg_dark.png') }}");
        }
    </style>
</head>
<body class="h-screen flex items-center justify-center p-6 text-gray-900 dark:text-white dark:bg-gray-900 transition-colors duration-300">

    <!-- Locale + theme toggles; `ltr:`/`rtl:` pin them to the start-side corner. -->
    <div class="absolute top-6 ltr:right-6 rtl:left-6 flex items-center gap-4 z-50">

        <button
            type="button"
            id="tadarab-theme-toggle"
            aria-label="Toggle dark mode"
            class="flex items-center justify-center w-10 h-10 rounded-full bg-white dark:bg-gray-800 ring-1 ring-gray-950/5 dark:ring-white/10 shadow-sm hover:ring-[#005952]/30 transition-all duration-300"
        >
            <svg id="tadarab-theme-toggle-sun" class="hidden dark:block w-5 h-5 text-[#C49A6C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg id="tadarab-theme-toggle-moon" class="block dark:hidden w-5 h-5 text-[#005952]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </button>

        @if(app()->getLocale() === 'ar')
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

    <script>
        document.getElementById('tadarab-theme-toggle').addEventListener('click', function () {
            var isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('tadarab-portal-theme', isDark ? 'dark' : 'light');
        });
    </script>

    <div class="w-full max-w-4xl">

        <div class="text-center mb-10">
            <img src="{{ asset('images/1.png') }}" alt="Tadarab" class="dark:hidden h-16 w-auto mx-auto mb-6">
            <img src="{{ asset('images/2-removebg-preview.png') }}" alt="Tadarab" class="hidden dark:block h-16 w-auto mx-auto mb-6">

            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                @if(app()->getLocale() === 'ar')
                    مرحبًا بك في نظام إدارة المتدربين
                @else
                    Welcome to the Trainee Management System
                @endif
            </h1>
            <p class="text-gray-500 dark:text-gray-400">
                @if(app()->getLocale() === 'ar')
                    يرجى اختيار بوابتك لتسجيل الدخول بأمان
                @else
                    Please select your portal to securely log in
                @endif
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <a href="{{ route('filament.staff.auth.login') }}" class="bg-white dark:bg-gray-800 rounded-2xl p-10 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 hover:shadow-xl hover:ring-[#005952]/30 transition-all duration-300 flex flex-col items-center justify-center text-center group cursor-pointer">
                <div class="bg-[#e6efee] dark:bg-[#0f3f3a] p-5 rounded-full mb-6 group-hover:bg-[#005952] transition-colors duration-300">
                    <svg class="w-8 h-8 text-[#005952] dark:text-[#95cfc6] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-[#005952] transition-colors duration-300">
                    @if(app()->getLocale() === 'ar')
                        بوابة الموظفين
                    @else
                        Employee Portal
                    @endif
                </h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    @if(app()->getLocale() === 'ar')
                        دخول آمن لمشرفي وموظفي المؤسسة المعتمدين
                    @else
                        Secure access for authorized supervisors and staff.
                    @endif
                </p>
            </a>

            <a href="{{ route('filament.trainee.auth.login') }}" class="bg-white dark:bg-gray-800 rounded-2xl p-10 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 hover:shadow-xl hover:ring-[#005952]/30 transition-all duration-300 flex flex-col items-center justify-center text-center group cursor-pointer">
                <div class="bg-[#e6efee] dark:bg-[#0f3f3a] p-5 rounded-full mb-6 group-hover:bg-[#005952] transition-colors duration-300">
                    <svg class="w-8 h-8 text-[#005952] dark:text-[#95cfc6] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-2 group-hover:text-[#005952] transition-colors duration-300">
                    @if(app()->getLocale() === 'ar')
                        بوابة المتدربين
                    @else
                        Trainee Portal
                    @endif
                </h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    @if(app()->getLocale() === 'ar')
                        دخول لأعضاء برنامج التدريب التعاوني
                    @else
                        Access for cooperative training program members.
                    @endif
                </p>
            </a>

        </div>
    </div>

</body>
</html>
