@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500">Welcome back, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Unread Messages -->
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Unread Messages</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['unread_contacts'] }}</dd>
            <div class="mt-2 text-sm text-red-600">
                <a href="{{ route('admin.contacts.index') }}" class="font-medium hover:text-red-500">View all<span
                        class="sr-only"> messages</span></a>
            </div>
        </div>

        <!-- Total Posts -->
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Total Blog Posts</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['posts'] }}</dd>
            <div class="mt-2 text-sm text-primary-600">
                <a href="{{ route('admin.posts.index') }}" class="font-medium hover:text-primary-500">Manage posts</a>
            </div>
        </div>

        <!-- Active Services -->
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Active Services</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['services'] }}</dd>
            <div class="mt-2 text-sm text-primary-600">
                <a href="{{ route('admin.services.index') }}" class="font-medium hover:text-primary-500">Manage services</a>
            </div>
        </div>

        <!-- Active Banners -->
        <div class="overflow-hidden rounded-lg bg-white px-4 py-5 shadow sm:p-6">
            <dt class="truncate text-sm font-medium text-gray-500">Active Banners</dt>
            <dd class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $stats['banners'] }}</dd>
            <div class="mt-2 text-sm text-primary-600">
                <a href="{{ route('admin.banners.index') }}" class="font-medium hover:text-primary-500">Manage banners</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Messages -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Recent Messages</h3>
            </div>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($latestContacts as $contact)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between">
                            <p class="truncate text-sm font-medium text-primary-600">{{ $contact->name }}</p>
                            <div class="ml-2 flex flex-shrink-0">
                                <p
                                    class="inline-flex rounded-full bg-gray-100 px-2 text-xs font-semibold leading-5 text-gray-800">
                                    {{ $contact->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    <svg class="mr-1.5 h-5 w-5 flex-shrink-0 text-gray-400" viewBox="0 0 20 20"
                                        fill="currentColor" aria-hidden="true">
                                        <path
                                            d="M3 4a2 2 0 00-2 2v1.161l8.441 4.221a1.25 1.25 0 001.118 0L19 7.162V6a2 2 0 00-2-2H3z" />
                                        <path
                                            d="M19 8.839l-7.77 3.885a2.75 2.75 0 01-2.46 0L1 8.839V14a2 2 0 002 2h14a2 2 0 002-2V8.839z" />
                                    </svg>
                                    {{ $contact->email }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $contact->message }}</p>
                    </li>
                @empty
                    <li class="px-4 py-5 text-center text-sm text-gray-500">No messages found.</li>
                @endforelse
            </ul>
            <div class="bg-gray-50 px-4 py-4 sm:px-6">
                <a href="{{ route('admin.contacts.index') }}"
                    class="text-sm font-medium text-primary-600 hover:text-primary-500">View all messages<span
                        class="sr-only"> recent messages</span></a>
            </div>
        </div>

        <!-- Popular Posts -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                <h3 class="text-base font-semibold leading-6 text-gray-900">Popular Posts</h3>
            </div>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse($popularPosts as $post)
                    <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $post->title_en ?? $post->title_id }}</p>
                            <div class="ml-2 flex flex-shrink-0">
                                <p
                                    class="inline-flex rounded-full bg-primary-100 px-2 text-xs font-semibold leading-5 text-primary-800">
                                    {{ $post->views }} Views</p>
                            </div>
                        </div>
                        <div class="mt-2 sm:flex sm:justify-between">
                            <div class="sm:flex">
                                <p class="flex items-center text-sm text-gray-500">
                                    Published {{ $post->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-5 text-center text-sm text-gray-500">No popular posts found.</li>
                @endforelse
            </ul>
            <div class="bg-gray-50 px-4 py-4 sm:px-6">
                <a href="{{ route('admin.posts.index') }}"
                    class="text-sm font-medium text-primary-600 hover:text-primary-500">View all posts<span class="sr-only">
                        popular posts</span></a>
            </div>
        </div>
    </div>
@endsection