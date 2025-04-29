<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

    {{-- TinyMCE --}}
    <script src="https://cdn.tiny.cloud/1/mttar1d341i8go3h2zdb3lbwiaovussuabpfmo6kl82n939d/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    {{--  Currency  --}}
    <script type="text/javascript" src="https://cdn.jsdelivr.net/gh/robsontenorio/mary@0.44.2/libs/currency/currency.js">
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased bg-base-200/50 dark:bg-base-200">

    {{-- NAVBAR mobile only --}}
    <x-nav sticky class="lg:hidden">
        <x-slot:brand>
            <div class="flex items-center gap-2">
                <svg class="w-9" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M33.6922 49.9999C32.9232 49.9999 32.1747 49.5905 31.7619 48.86L24.929 36.7354L18.096 48.86C17.4809 49.9493 16.1192 50.3226 15.0549 49.6947C13.9907 49.0654 13.6264 47.6694 14.2396 46.58L23.0007 31.037C23.3974 30.3324 24.1338 29.897 24.929 29.897C25.7242 29.897 26.4586 30.3324 26.8572 31.037L35.6184 46.58C36.2335 47.6694 35.8673 49.0654 34.803 49.6947C34.453 49.9001 34.0705 49.9999 33.6922 49.9999Z"
                        fill="#007AD2" />
                    <path
                        d="M24.9299 20.1044C24.1347 20.1044 23.4002 19.669 23.0016 18.9644L14.2404 3.42137C13.6253 2.33058 13.9916 0.935983 15.0558 0.30668C16.1201 -0.32407 17.4818 0.0491749 18.0969 1.14141L24.9299 13.2645L31.7628 1.14141C32.3779 0.0506216 33.7396 -0.321176 34.8039 0.30668C35.8682 0.935983 36.2324 2.33058 35.6193 3.42137L26.8581 18.9644C26.4595 19.669 25.725 20.1044 24.9299 20.1044Z"
                        fill="#007AD2" />
                    <path
                        d="M49.7026 27.2147C49.306 26.5102 48.5695 26.0747 47.7743 26.0747H30.2519C29.4567 26.0747 28.7223 26.5102 28.3237 27.2147C27.9251 27.9192 27.9271 28.7901 28.3237 29.4946L37.0849 45.0377C37.4815 45.7422 38.2179 46.1777 39.0131 46.1777C39.8083 46.1777 40.5428 45.7422 40.9414 45.0377L49.7026 29.4946C50.0992 28.7872 50.0992 27.9192 49.7026 27.2147Z"
                        fill="#D00AF0" />
                    <path
                        d="M10.9869 46.2111C10.6085 46.2111 10.2262 46.1113 9.87602 45.9044C8.81177 45.2737 8.4475 43.8791 9.06063 42.7897L15.8936 30.6652H2.22571C0.995498 30.6652 0 29.6453 0 28.3852C0 27.1251 0.995498 26.1067 2.22571 26.1067H19.7481C20.5433 26.1067 21.2777 26.5407 21.6763 27.2467C22.0749 27.9512 22.0729 28.8207 21.6763 29.5252L12.9151 45.0697C12.5044 45.8032 11.7558 46.2111 10.9869 46.2111Z"
                        fill="#007AD2" />
                    <path
                        d="M19.75 24.1306H2.22766C0.99745 24.1306 0.00195312 23.1122 0.00195312 21.8521C0.00195312 20.5921 0.99745 19.5722 2.22766 19.5722H15.8955L9.06264 7.44759C8.44754 6.35824 8.81378 4.96364 9.87803 4.33289C10.9423 3.70359 12.304 4.07539 12.9191 5.16763L21.6803 20.7121C22.0769 21.4167 22.0769 22.2861 21.6803 22.9907C21.2837 23.6966 20.5451 24.1306 19.75 24.1306Z"
                        fill="#007AD2" />
                </svg>
                <span class="font-semibold text-3xl mx-2 text-[#007ad2] hidden-when-collapsed">Graduats</span>
            </div>
        </x-slot:brand>
        <x-slot:actions>
            <label for="main-drawer" class="lg:hidden me-3">
                <x-icon name="o-bars-3" class="cursor-pointer" />
            </label>
        </x-slot:actions>
    </x-nav>

    {{-- MAIN --}}
    <x-main full-width>
        {{-- SIDEBAR --}}
        <x-slot:sidebar drawer="main-drawer" collapsible class="bg-base-100 lg:bg-inherit">

            {{-- BRAND --}}
            <div class="mx-4 pt-5">
                <div class="flex items-center gap-2">
                    <svg class="w-9" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M33.6922 49.9999C32.9232 49.9999 32.1747 49.5905 31.7619 48.86L24.929 36.7354L18.096 48.86C17.4809 49.9493 16.1192 50.3226 15.0549 49.6947C13.9907 49.0654 13.6264 47.6694 14.2396 46.58L23.0007 31.037C23.3974 30.3324 24.1338 29.897 24.929 29.897C25.7242 29.897 26.4586 30.3324 26.8572 31.037L35.6184 46.58C36.2335 47.6694 35.8673 49.0654 34.803 49.6947C34.453 49.9001 34.0705 49.9999 33.6922 49.9999Z"
                            fill="#007AD2" />
                        <path
                            d="M24.9299 20.1044C24.1347 20.1044 23.4002 19.669 23.0016 18.9644L14.2404 3.42137C13.6253 2.33058 13.9916 0.935983 15.0558 0.30668C16.1201 -0.32407 17.4818 0.0491749 18.0969 1.14141L24.9299 13.2645L31.7628 1.14141C32.3779 0.0506216 33.7396 -0.321176 34.8039 0.30668C35.8682 0.935983 36.2324 2.33058 35.6193 3.42137L26.8581 18.9644C26.4595 19.669 25.725 20.1044 24.9299 20.1044Z"
                            fill="#007AD2" />
                        <path
                            d="M49.7026 27.2147C49.306 26.5102 48.5695 26.0747 47.7743 26.0747H30.2519C29.4567 26.0747 28.7223 26.5102 28.3237 27.2147C27.9251 27.9192 27.9271 28.7901 28.3237 29.4946L37.0849 45.0377C37.4815 45.7422 38.2179 46.1777 39.0131 46.1777C39.8083 46.1777 40.5428 45.7422 40.9414 45.0377L49.7026 29.4946C50.0992 28.7872 50.0992 27.9192 49.7026 27.2147Z"
                            fill="#D00AF0" />
                        <path
                            d="M10.9869 46.2111C10.6085 46.2111 10.2262 46.1113 9.87602 45.9044C8.81177 45.2737 8.4475 43.8791 9.06063 42.7897L15.8936 30.6652H2.22571C0.995498 30.6652 0 29.6453 0 28.3852C0 27.1251 0.995498 26.1067 2.22571 26.1067H19.7481C20.5433 26.1067 21.2777 26.5407 21.6763 27.2467C22.0749 27.9512 22.0729 28.8207 21.6763 29.5252L12.9151 45.0697C12.5044 45.8032 11.7558 46.2111 10.9869 46.2111Z"
                            fill="#007AD2" />
                        <path
                            d="M19.75 24.1306H2.22766C0.99745 24.1306 0.00195312 23.1122 0.00195312 21.8521C0.00195312 20.5921 0.99745 19.5722 2.22766 19.5722H15.8955L9.06264 7.44759C8.44754 6.35824 8.81378 4.96364 9.87803 4.33289C10.9423 3.70359 12.304 4.07539 12.9191 5.16763L21.6803 20.7121C22.0769 21.4167 22.0769 22.2861 21.6803 22.9907C21.2837 23.6966 20.5451 24.1306 19.75 24.1306Z"
                            fill="#007AD2" />
                    </svg>
                    <span class="font-semibold text-3xl mx-2 text-[#007ad2] hidden-when-collapsed">Graduats</span>
                </div>
            </div>

            {{-- MENU --}}
            <x-menu activate-by-route>

                {{-- User --}}
                @if ($user = auth()->user())
                    <x-menu-separator />

                    <x-list-item :item="$user" value="name" sub-value="email" no-separator no-hover
                        class="-mx-2 !-my-2 rounded">
                        <x-slot:actions>
                            <x-button icon="o-power" class="btn-circle btn-ghost btn-xs" tooltip-left="logoff"
                                no-wire-navigate link="/logout" />
                        </x-slot:actions>
                    </x-list-item>

                    <x-menu-separator />
                @endif

                <x-menu-item title="Dashboard" icon="o-chart-bar-square" link="/dashboard" />
                <x-menu-item title="Course" icon="o-book-open" link="/course" />
                <x-menu-sub title="Settings" icon="o-cog-6-tooth">
                    <x-menu-item title="Category" icon="o-queue-list" link="/category" />
                    <x-menu-item title="Benefit" icon="o-queue-list" link="/benefit" />
                    <x-menu-item title="Type" icon="o-queue-list" link="/type" />
                    <x-menu-item title="Learning Mode" icon="o-queue-list" link="/learning-mode" />
                    <x-menu-item title="Lesson Type" icon="o-queue-list" link="/lesson-type" />
                </x-menu-sub>
                <x-menu-item title="User" icon="o-user-group" link="/user" />
                <x-menu-item title="Mentor" icon="o-users" link="/mentor" />
            </x-menu>
        </x-slot:sidebar>

        {{-- The `$slot` goes here --}}
        <x-slot:content>
            {{ $slot }}
        </x-slot:content>
    </x-main>

    {{--  TOAST area --}}
    <x-toast />
</body>

</html>
