@extends('layouts.app')

@section('title', __('Our Blog'))
@section('meta_description', __('Read our latest insights and articles about technology, business, and digital transformation.'))

@section('content')
    <div class="bg-gray-900 py-20 text-center text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-900 to-gray-900 opacity-90 z-0"></div>
        <div class="absolute inset-0 z-0"
            style="background-image: url('https://images.unsplash.com/photo-1499750310159-529801977349?auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; opacity: 0.2;">
        </div>

        <div class="container-custom relative z-10">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-4">{{ __('Our Blog') }}</h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                {{ __('Insights, news, and articles from our expert team.') }}</p>
        </div>
    </div>

    <div class="section bg-gray-50">
        <div class="container-custom">
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                        <article
                            class="card group flex flex-col h-full bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                            <div class="relative overflow-hidden h-60">
                                <img src="{{ Str::startsWith($post->featured_image, 'http') ? $post->featured_image : Storage::url($post->featured_image) }}"
                                    alt="{{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"></div>
                                <div
                                    class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-primary-600 shadow-sm uppercase tracking-wide">
                                    {{ __('Article') }}
                                </div>
                            </div>
                            <div class="p-6 flex-grow flex flex-col">
                                <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg> {{ $post->created_at->format('M d, Y') }}</span>
                                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg> {{ $post->views }}</span>
                                </div>
                                <h2
                                    class="text-xl font-bold mb-3 font-heading group-hover:text-primary-600 transition-colors line-clamp-2">
                                    <a href="{{ route('blog.show', $post->{'slug_' . app()->getLocale()}) }}">
                                        {{ $post->{'title_' . app()->getLocale()} ?? $post->title_id }}
                                    </a>
                                </h2>
                                <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed">
                                    {{ $post->{'excerpt_' . app()->getLocale()} ?? $post->excerpt_id }}
                                </p>
                                <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center text-sm">
                                    <div class="flex items-center text-gray-600 font-medium">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center mr-2 text-xs font-bold text-gray-500">
                                            {{ substr($post->author, 0, 1) }}
                                        </div>
                                        {{ $post->author }}
                                    </div>
                                    <a href="{{ route('blog.show', $post->{'slug_' . app()->getLocale()}) }}"
                                        class="text-primary-600 font-semibold hover:text-primary-700 inline-flex items-center group-hover:translate-x-1 transition-transform">
                                        {{ __('Read More') }} <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">{{ __('No posts found') }}</h3>
                    <p class="mt-2 text-gray-500">{{ __('Check back later for new updates.') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection