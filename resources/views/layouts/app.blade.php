<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Company Profile'))</title>
    <meta name="description" content="@yield('meta_description', 'Professional & Modern Company Profile')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
        :class="{ 'bg-white/90 backdrop-blur-md shadow-md': scrolled, 'bg-transparent': !scrolled && window.location.pathname === '/', 'bg-white shadow-md': window.location.pathname !== '/' }"
        class="fixed w-full z-50 transition-all duration-300 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">

                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        @php $logo = \App\Models\Setting::get('site_logo'); @endphp
                        @if($logo && $logo !== 'logo.png')
                            <img src="{{ Storage::url($logo) }}" alt="Logo" class="h-10 w-auto">
                        @else
                            <div class="font-bold text-2xl font-heading tracking-tight">
                                <span class="text-primary-600">Company</span><span class="text-gray-900">Profile</span>
                            </div>
                        @endif
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-primary-600 font-medium transition duration-150 {{ request()->routeIs('home') ? 'text-primary-600 font-bold' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('home') }}#about"
                        class="text-gray-700 hover:text-primary-600 font-medium transition duration-150">{{ __('About Us') }}</a>
                    <a href="{{ route('home') }}#services"
                        class="text-gray-700 hover:text-primary-600 font-medium transition duration-150">{{ __('Services') }}</a>
                    <a href="{{ route('blog.index') }}"
                        class="text-gray-700 hover:text-primary-600 font-medium transition duration-150 {{ request()->routeIs('blog.*') ? 'text-primary-600 font-bold' : '' }}">{{ __('Blog') }}</a>
                    <a href="{{ route('contact.index') }}"
                        class="text-gray-700 hover:text-primary-600 font-medium transition duration-150 {{ request()->routeIs('contact.*') ? 'text-primary-600 font-bold' : '' }}">{{ __('Contact') }}</a>

                    <!-- Language Switcher -->
                    <div class="relative ml-4" x-data="{ langOpen: false }">
                        <button @click="langOpen = !langOpen" @click.away="langOpen = false"
                            class="flex items-center space-x-1 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <span class="uppercase font-semibold text-sm">{{ app()->getLocale() }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="langOpen" x-transition
                            class="absolute right-0 mt-2 w-32 bg-white rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 z-50"
                            style="display: none;">
                            <a href="{{ route('lang.switch', 'id') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center justify-between">
                                <span>Indonesia</span>
                                @if(app()->getLocale() == 'id') <span class="text-primary-600">✓</span> @endif
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center justify-between">
                                <span>English</span>
                                @if(app()->getLocale() == 'en') <span class="text-primary-600">✓</span> @endif
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="-mr-2 flex items-center md:hidden">
                    <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:text-primary-600 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div :class="{'block': open, 'hidden': !open}"
            class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full left-0 z-40">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('home') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 {{ request()->routeIs('home') ? 'bg-gray-50 text-primary-600' : '' }}">{{ __('Home') }}</a>
                <a href="{{ route('home') }}#about"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50">{{ __('About Us') }}</a>
                <a href="{{ route('home') }}#services"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50">{{ __('Services') }}</a>
                <a href="{{ route('blog.index') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 {{ request()->routeIs('blog.*') ? 'bg-gray-50 text-primary-600' : '' }}">{{ __('Blog') }}</a>
                <a href="{{ route('contact.index') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary-600 hover:bg-gray-50 {{ request()->routeIs('contact.*') ? 'bg-gray-50 text-primary-600' : '' }}">{{ __('Contact') }}</a>

                <div class="border-t border-gray-200 my-2"></div>

                <div class="px-3 py-2">
                    <p class="text-sm font-medium text-gray-500 mb-2">Language / Bahasa</p>
                    <div class="flex space-x-4">
                        <a href="{{ route('lang.switch', 'id') }}"
                            class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded text-sm {{ app()->getLocale() == 'id' ? 'ring-2 ring-primary-500' : '' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}"
                            class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded text-sm {{ app()->getLocale() == 'en' ? 'ring-2 ring-primary-500' : '' }}">EN</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-grow pt-20"> <!-- Added pt-20 to push content below fixed navbar -->
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Company Info -->
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold font-heading">Company <span class="text-primary-500">Profile</span>
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        {{ \App\Models\Setting::get('footer_description', 'Building definitive technology solutions to empower your business growth and digital transformation journey.') }}
                    </p>
                    <!-- Social Icons -->
                    <div class="flex space-x-4 pt-2">
                        <!-- Facebook -->
                        <a href="#" class="text-gray-400 hover:text-primary-500 transition-colors">
                            <span class="sr-only">Facebook</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" />
                            </svg>
                        </a>
                        <!-- Instagram -->
                        <a href="#" class="text-gray-400 hover:text-primary-500 transition-colors">
                            <span class="sr-only">Instagram</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772 4.902 4.902 0 011.772-1.153c.636-.247 1.363-.416 2.427-.465C9.673 2.013 10.03 2 12.457 2h-.142zm0 1.802c-2.39 0-2.694.012-3.666.059-.972.049-1.498.218-1.848.354a3.102 3.102 0 00-1.144.75 3.102 3.102 0 00-.75 1.144c-.136.35-.305.876-.354 1.848-.047.97-.058 1.25-.058 3.568 0 2.316.011 2.597.058 3.568.049.974.218 1.498.354 1.848.246.61.644 1.096 1.144 1.75a3.102 3.102 0 001.75 1.144c.35.136.876.305 1.848.354.972.047 1.25.058 3.568.058 2.316 0 2.597-.011 3.568-.058.974-.049 1.498-.218 1.848-.354a3.102 3.102 0 001.144-.75 3.102 3.102 0 00.75-1.144c.136-.35.305-.876.354-1.848.047-.97.058-1.25.058-3.568 0-2.316-.011-2.597-.058-3.568-.049-.974-.218-1.498-.354-1.848a3.102 3.102 0 00-.75-1.144 3.102 3.102 0 00-1.144-.75c-.35-.136-.876-.305-1.848-.354-.972-.047-1.25-.058-3.568-.058zm0 5.392a2.802 2.802 0 100 5.604 2.802 2.802 0 000-5.604zm0 3.793a1.002 1.002 0 110-2.004 1.002 1.002 0 010 2.004zM16.656 6.136a1.08 1.08 0 11-2.16 0 1.08 1.08 0 012.16 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                        <!-- LinkedIn -->
                        <a href="#" class="text-gray-400 hover:text-primary-500 transition-colors">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-4 font-heading">{{ __('Quick Links') }}</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('home') }}"
                                class="hover:text-primary-500 transition-colors">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('home') }}#about"
                                class="hover:text-primary-500 transition-colors">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('home') }}#services"
                                class="hover:text-primary-500 transition-colors">{{ __('Our Services') }}</a></li>
                        <li><a href="{{ route('blog.index') }}"
                                class="hover:text-primary-500 transition-colors">{{ __('Blog') }}</a></li>
                        <li><a href="{{ route('contact.index') }}"
                                class="hover:text-primary-500 transition-colors">{{ __('Contact Us') }}</a></li>
                    </ul>
                </div>

                <!-- Services (Static for now, dynamic later) -->
                <div>
                    <h4 class="text-lg font-bold mb-4 font-heading">{{ __('Our Services') }}</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        @foreach(\App\Models\Service::active()->take(4)->get() as $service)
                            <li><a href="{{ route('home') }}#services"
                                    class="hover:text-primary-500 transition-colors">{{ $service->{'title_' . app()->getLocale()} ?? $service->title_id }}</a>
                            </li>
                        @endforeach
                        @if(\App\Models\Service::count() == 0)
                            <li><a href="#" class="hover:text-primary-500 transition-colors">Web Development</a></li>
                            <li><a href="#" class="hover:text-primary-500 transition-colors">Mobile Apps</a></li>
                            <li><a href="#" class="hover:text-primary-500 transition-colors">Digital Marketing</a></li>
                        @endif
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold mb-4 font-heading">{{ __('Contact') }}</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 mr-3 text-primary-500 mt-0.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ \App\Models\Setting::get('company_address', 'Jl. Jendral Sudirman No. 123, Jakarta Selatan, Indonesia') }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-3 text-primary-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ \App\Models\Setting::get('company_email', 'info@companyprofile.com') }}</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-3 text-primary-500" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ \App\Models\Setting::get('company_phone', '+62 21 1234 5678') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 mt-8 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('All Rights Reserved') }}.</p>
                <div class="mt-2 space-x-4">
                    <a href="#" class="hover:text-white transition-colors">{{ __('Privacy Policy') }}</a>
                    <span class="text-gray-700">|</span>
                    <a href="#" class="hover:text-white transition-colors">{{ __('Terms of Service') }}</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>