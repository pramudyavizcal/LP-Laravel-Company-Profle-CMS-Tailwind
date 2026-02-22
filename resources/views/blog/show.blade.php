@extends('layouts.app')

@section('title', ($post->{'title_' . app()->getLocale()} ?? $post->title_id) . ' - ' . config('app.name'))
@section('meta_description', Str::limit($post->{'excerpt_' . app()->getLocale()} ?? $post->excerpt_id, 160))

@section('content')
    <article class="bg-white">
        <!-- Featured Image -->
        <div class="h-[40vh] md:h-[50vh] relative min-h-[300px]">
            <img src="{{ Str::startsWith($post->featured_image, 'http') ? $post->featured_image : Storage::url($post->featured_image) }}"
                alt="{{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-90"></div>
            <div class="absolute bottom-0 left-0 w-full p-6 md:p-12 text-white container-custom">
                <div class="max-w-4xl mx-auto">
                    <div class="flex items-center space-x-4 mb-4 text-sm md:text-base font-medium text-primary-200">
                        <span
                            class="bg-primary-600/80 backdrop-blur px-3 py-1 rounded-full text-white">{{ __('Article') }}</span>
                        <span>&bull;</span>
                        <span>{{ $post->created_at->format('M d, Y') }}</span>
                        <span>&bull;</span>
                        <span>{{ $post->views }} {{ __('Views') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-5xl font-bold font-heading leading-tight mb-4 text-shadow">
                        {{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}
                    </h1>
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center text-white font-bold backdrop-blur">
                            {{ substr($post->author, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-semibold">{{ $post->author }}</p>
                            <p class="text-xs text-gray-300">{{ __('Author') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="container-custom py-12 md:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-8">
                    <div class="prose prose-lg prose-primary max-w-none text-gray-700 leading-relaxed">
                        {!! $post->{'content_' . app()->getLocale()} ?? $post->content_id !!}
                    </div>

                    <!-- Share Buttons -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h3 class="font-bold text-gray-900 mb-4">{{ __('Share this article') }}</h3>
                        <div class="flex space-x-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
                                </svg> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ $post->{'title_' . app()->getLocale()} }}"
                                target="_blank"
                                class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z">
                                    </path>
                                </svg> Twitter
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current() }}"
                                target="_blank"
                                class="bg-blue-800 hover:bg-blue-900 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z">
                                    </path>
                                    <circle cx="4" cy="4" r="2"></circle>
                                </svg> LinkedIn
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 space-y-8">
                    <!-- Related Posts -->
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 shadow-sm sticky top-24">
                        <h3 class="text-xl font-bold font-heading mb-6 pb-2 border-b border-gray-200">
                            {{ __('Related Posts') }}</h3>
                        <div class="space-y-6">
                            @forelse($relatedPosts as $related)
                                <div class="group flex space-x-4">
                                    <div class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden">
                                        <img src="{{ Str::startsWith($related->featured_image, 'http') ? $related->featured_image : Storage::url($related->featured_image) }}"
                                            alt="{{ $related->title_en }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                    </div>
                                    <div>
                                        <h4
                                            class="font-bold text-gray-900 group-hover:text-primary-600 transition-colors line-clamp-2 text-sm leading-snug mb-1">
                                            <a href="{{ route('blog.show', $related->{'slug_' . app()->getLocale()}) }}">
                                                {{ $related->{'title_' . app()->getLocale()} ?? $related->title_id }}
                                            </a>
                                        </h4>
                                        <span class="text-xs text-gray-500">{{ $related->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-sm">{{ __('No related posts found.') }}</p>
                            @endforelse
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ route('blog.index') }}" class="btn w-full btn-outline justify-center text-sm py-2">
                                {{ __('View All Posts') }}
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </article>

    <!-- Call to Action -->
    <section class="py-16 bg-primary-600 text-white">
        <div class="container-custom text-center">
            <h2 class="text-3xl font-bold font-heading mb-4">{{ __('Liked what you read?') }}</h2>
            <p class="text-primary-100 mb-8 max-w-2xl mx-auto">
                {{ __('Subscribe to our newsletter or contact us to discuss how we can apply these insights to your business.') }}
            </p>
            <a href="{{ route('contact.index') }}"
                class="btn bg-white text-primary-700 hover:bg-gray-100 shadow-lg px-8 py-3 rounded-full font-bold">
                {{ __('Contact Us') }}
            </a>
        </div>
    </section>
@endsection