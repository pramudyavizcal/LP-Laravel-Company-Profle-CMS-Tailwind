@extends('layouts.app')

@section('content')

    <!-- Hero Section (Banner Slider) -->
    <div x-data="{ 
            activeSlide: 0, 
            slides: {{ $banners->count() > 0 ? $banners->count() : 1 }}, 
            timer: null,
            next() { 
                this.activeSlide = (this.activeSlide === this.slides - 1) ? 0 : this.activeSlide + 1; 
            },
            prev() { 
                this.activeSlide = (this.activeSlide === 0) ? this.slides - 1 : this.activeSlide - 1; 
            },
            startAutoplay() {
                this.timer = setInterval(() => this.next(), 5000);
            },
            stopAutoplay() {
                clearInterval(this.timer);
            }
        }" x-init="startAutoplay()" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()"
        class="relative h-screen bg-gray-900 overflow-hidden text-white">

        <!-- Slides -->
        @forelse($banners as $index => $banner)
            <div x-show="activeSlide === {{ $index }}" x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 transform scale-105"
                x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-700"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="absolute inset-0 flex items-center justify-center">

                <!-- Background Image -->
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ Str::startsWith($banner->image, 'http') ? $banner->image : Storage::url($banner->image) }}');">
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
            </div>

                <!-- Content -->
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center"
                    x-show="activeSlide === {{ $index }}" x-transition:enter="transition ease-out duration-1000 delay-300"
                    x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">

                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold font-heading mb-6 leading-tight">
                        {{ $banner->{'title_' . app()->getLocale()} ?? $banner->title_id }}
                    </h1>

                    <p class="text-xl md:text-2xl text-gray-200 mb-10 max-w-3xl mx-auto">
                        {{ $banner->{'subtitle_' . app()->getLocale()} ?? $banner->subtitle_id }}
                    </p>

                    @if($banner->button_link)
                        <a href="{{ $banner->button_link }}"
                            class="btn btn-primary text-lg px-8 py-4 rounded-full shadow-lg hover:shadow-primary-500/30">
                            {{ $banner->{'button_text_' . app()->getLocale()} ?? ($banner->button_text_id ?? __('Learn More')) }}
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <!-- Default Slide if no banners -->
            <div x-show="activeSlide === 0" class="absolute inset-0 flex items-center justify-center">
                <div class="absolute inset-0 bg-cover bg-center"
                    style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80');">
                    <div class="absolute inset-0 bg-black opacity-60"></div>
                </div>
                <div class="relative z-10 text-center px-4">
                    <h1 class="text-5xl md:text-7xl font-bold font-heading mb-6 tracking-tight">Welcome to <span
                            class="text-primary-400">Company</span>Profile</h1>
                    <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-2xl mx-auto">Innovating the future with technology
                        and creativity.</p>
                    <a href="#about" class="btn btn-primary rounded-full px-8 py-4 text-lg">{{ __('Get Started') }}</a>
                </div>
            </div>
        @endforelse

        <!-- Navigation Arrows -->
        @if($banners->count() > 1)
            <button @click="prev()"
                class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-sm p-3 rounded-full text-white transition-all z-20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button @click="next()"
                class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-sm p-3 rounded-full text-white transition-all z-20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        @endif

        <!-- Dots -->
        <div class="absolute bottom-10 left-0 right-0 flex justify-center space-x-3 z-20">
            <template x-for="i in slides">
                <button @click="activeSlide = i - 1"
                    :class="{'w-8 bg-primary-500': activeSlide === i - 1, 'w-2 bg-white/50 hover:bg-white': activeSlide !== i - 1}"
                    class="h-2 rounded-full transition-all duration-300"></button>
            </template>
        </div>
    </div>

    <!-- About Section -->
    <section id="about" class="section bg-white relative overflow-hidden">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Image with decorative elements -->
                <div class="relative" x-data="{ inView: false }" x-intersect.threshold.0.5="inView = true">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl z-10 transform transition-all duration-1000"
                        :class="inView ? 'translate-x-0 opacity-100' : '-translate-x-10 opacity-0'">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80"
                            alt="About Us" class="w-full h-auto object-cover">
                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-primary-900/30 to-transparent"></div>
                    </div>
                    <!-- Decorative pattern -->
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-primary-100 rounded-full z-0 opacity-50"></div>
                    <div class="absolute -top-10 -right-10 w-60 h-60 bg-secondary-100 rounded-full z-0 opacity-50"></div>
                </div>

                <!-- Content -->
                <div x-data="{ inView: false }" x-intersect.threshold.0.5="inView = true"
                    class="transform transition-all duration-1000 delay-300"
                    :class="inView ? 'translate-x-0 opacity-100' : 'translate-x-10 opacity-0'">
                    <h2 class="section-title">{{ \App\Models\Setting::get('about_title', __('About Us')) }}</h2>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full mb-8"></div>

                    <div class="prose prose-lg text-gray-600 mb-8">
                        {!! \App\Models\Setting::get('about_text', '<p class="mb-4">We are a forward-thinking company dedicated to providing top-notch solutions for modern businesses. With years of experience and a team of passionate professionals, we help you navigate the digital landscape with confidence.</p><p>Our mission is to empower organizations through innovative technology and creative strategy. We believe in building lasting relationships based on trust, quality, and results.</p>') !!}
                    </div>

                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="border-l-4 border-primary-500 pl-4">
                            <h4 class="text-3xl font-bold text-gray-900 count-up" x-data="{ count: 0 }"
                                x-init="setTimeout(() => count = 50, 1000)">50+</h4>
                            <p class="text-sm text-gray-500 uppercase tracking-wider">Projects Completed</p>
                        </div>
                        <div class="border-l-4 border-secondary-500 pl-4">
                            <h4 class="text-3xl font-bold text-gray-900">98%</h4>
                            <p class="text-sm text-gray-500 uppercase tracking-wider">Client Satisfaction</p>
                        </div>
                    </div>

                    <a href="{{ route('contact.index') }}"
                        class="btn btn-outline border-gray-900 text-gray-900 hover:bg-gray-900 hover:text-white rounded-full">
                        {{ __('Contact Us') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section bg-gray-50 relative">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-5"
            style="background-image: radial-gradient(#444 1px, transparent 1px); background-size: 20px 20px;"></div>

        <div class="container-custom relative z-10">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h2 class="section-title">{{ __('Our Services') }}</h2>
                <p class="section-subtitle">
                    {{ __('We offer a comprehensive range of services to help you achieve your business goals.') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($services as $service)
                    <div
                        class="group card bg-white p-8 hover:bg-primary-600 transition-all duration-300 hover:text-white border border-gray-100">
                        <div
                            class="w-14 h-14 bg-primary-100 text-primary-600 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:bg-white/20 group-hover:text-white transition-colors duration-300">
                            <i class="{{ $service->icon ?? 'fas fa-layer-group' }}"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3 font-heading">
                            {{ $service->{'title_' . app()->getLocale()} ?? $service->title_id }}</h3>
                        <p class="text-gray-600 group-hover:text-white/90 leading-relaxed transition-colors duration-300">
                            {{ Str::limit($service->{'description_' . app()->getLocale()} ?? $service->description_id, 120) }}
                        </p>
                        <div class="mt-6">
                            <a href="#"
                                class="inline-flex items-center text-primary-600 font-semibold group-hover:text-white transition-colors">
                                {{ __('Read More') }}
                                <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Demo Services -->
                    @foreach(['Web Development', 'Mobile Apps', 'Digital Marketing', 'UI/UX Design', 'Cloud Solutions', 'Consulting'] as $title)
                        <div
                            class="group card bg-white p-8 hover:bg-primary-600 transition-all duration-300 hover:text-white border border-gray-100">
                            <div
                                class="w-14 h-14 bg-primary-100 text-primary-600 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:bg-white/20 group-hover:text-white transition-colors duration-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold mb-3 font-heading">{{ $title }}</h3>
                            <p class="text-gray-600 group-hover:text-white/90 leading-relaxed transition-colors duration-300">
                                Professional {{ strtolower($title) }} services tailored to your specific business needs and
                                requirements.
                            </p>
                            <div class="mt-6">
                                <a href="#"
                                    class="inline-flex items-center text-primary-600 font-semibold group-hover:text-white transition-colors">
                                    {{ __('Read More') }}
                                    <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-gradient-to-r from-primary-600 to-primary-800 text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
            <div class="absolute w-96 h-96 bg-white/10 rounded-full -top-20 -left-20 animate-pulse"></div>
            <div class="absolute w-64 h-64 bg-white/10 rounded-full bottom-10 right-10 animate-pulse animation-delay-400">
            </div>
        </div>

        <div class="container-custom relative z-10 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-heading">{{ __('Ready to Start Your Project?') }}</h2>
            <p class="text-xl text-primary-100 mb-10 max-w-2xl mx-auto">
                Let's discuss how we can help your business grow. Get in touch with us today for a free consultation.
            </p>
            <a href="{{ route('contact.index') }}"
                class="btn bg-white text-primary-700 hover:bg-gray-100 shadow-xl px-10 py-4 text-lg rounded-full font-bold transform hover:-translate-y-1 transition-all">
                {{ __('Contact Us Now') }}
            </a>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="section bg-white">
        <div class="container-custom">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="section-title">{{ __('Latest Blog Posts') }}</h2>
                    <p class="section-subtitle m-0">{{ __('Insights, news, and articles from our team.') }}</p>
                </div>
                <a href="{{ route('blog.index') }}"
                    class="hidden md:inline-flex items-center font-semibold text-primary-600 hover:text-primary-700">
                    {{ __('View All Posts') }} <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    <article class="card group flex flex-col h-full">
                        <div class="relative overflow-hidden h-60">
                            <img src="{{ Str::startsWith($post->featured_image, 'http') ? $post->featured_image : Storage::url($post->featured_image) }}"
                                alt="{{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}"
                                class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"></div>
                            <div
                                class="absolute bottom-0 left-0 bg-white/90 backdrop-blur px-4 py-2 m-4 rounded-lg text-sm font-semibold text-gray-800 shadow-sm">
                                {{ $post->created_at->format('d M, Y') }}
                            </div>
                        </div>
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-xl font-bold mb-3 font-heading group-hover:text-primary-600 transition-colors">
                                <a href="{{ route('blog.show', $post->{'slug_' . app()->getLocale()}) }}">
                                    {{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}
                                </a>
                            </h3>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ $post->{'excerpt_' . app()->getLocale()} ?? $post->excerpt_id }}
                            </p>
                            <div
                                class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center text-sm text-gray-500">
                                <span>{{ __('By') }} {{ $post->author ?? 'Admin' }}</span>
                                <a href="{{ route('blog.show', $post->{'slug_' . app()->getLocale()}) }}"
                                    class="text-primary-600 font-medium hover:text-primary-700">{{ __('Read More') }}</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <!-- Demo Blog Posts -->
                    @for($i = 1; $i <= 3; $i++)
                        <article class="card group flex flex-col h-full">
                            <div class="relative overflow-hidden h-60">
                                <img src="https://images.unsplash.com/photo-{{ $i == 1 ? '1499750310159-529801977349' : ($i == 2 ? '1542744173-8e7e53415bb0' : '1519389950476-cca58ebb4193') }}?auto=format&fit=crop&w=800&q=80"
                                    alt="Blog Post"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                <div
                                    class="absolute bottom-0 left-0 bg-white/90 backdrop-blur px-4 py-2 m-4 rounded-lg text-sm font-semibold text-gray-800 shadow-sm">
                                    {{ now()->subDays($i * 2)->format('d M, Y') }}
                                </div>
                            </div>
                            <div class="p-6 flex-grow flex flex-col">
                                <h3 class="text-xl font-bold mb-3 font-heading group-hover:text-primary-600 transition-colors">
                                    <a href="#">Understanding Digital Transformation in {{ date('Y') }}</a>
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    Digital transformation is not just about technology, it's about cultural change and adapting to
                                    the new market reality.
                                </p>
                                <div
                                    class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center text-sm text-gray-500">
                                    <span>{{ __('By') }} Admin</span>
                                    <a href="#"
                                        class="text-primary-600 font-medium hover:text-primary-700">{{ __('Read More') }}</a>
                                </div>
                            </div>
                        </article>
                    @endfor
                @endforelse
            </div>

            <div class="mt-10 text-center md:hidden">
                <a href="{{ route('blog.index') }}"
                    class="btn btn-outline border-primary-600 text-primary-600 w-full justify-center">
                    {{ __('View All Posts') }}
                </a>
            </div>
        </div>
    </section>

@endsection