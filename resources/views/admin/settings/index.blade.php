@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold leading-6 text-gray-900">Settings</h1>
            <p class="mt-2 text-sm text-gray-700">Manage your website configuration, contact information, and social media
                links.</p>
        </div>
    </div>

    <div class="mt-8 bg-white shadow sm:rounded-lg overflow-hidden">
        <div x-data="{ activeTab: 'general' }">
            <!-- Tabs -->
            <div class="border-b border-gray-200 bg-gray-50/50">
                <nav class="-mb-px flex space-x-8 px-6" aria-label="Tabs">
                    @foreach($settings as $group => $items)
                        <button @click="activeTab = '{{ $group }}'"
                            :class="activeTab === '{{ $group }}' ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'"
                            class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium capitalize">
                            {{ $group }}
                        </button>
                    @endforeach
                </nav>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="p-6">
                    @foreach($settings as $group => $items)
                        <div x-show="activeTab === '{{ $group }}'" class="space-y-6">
                            @foreach($items as $setting)
                                <div class="grid grid-cols-1 gap-y-4 sm:grid-cols-6 sm:gap-x-8 sm:items-start">
                                    <label class="block text-sm font-medium leading-6 text-gray-900 sm:pt-1.5 sm:col-span-1">
                                        {{ ucwords(str_replace('_', ' ', $setting->key)) }}
                                    </label>
                                    <div class="sm:col-span-5">
                                        @if($setting->type === 'image')
                                            <div class="flex items-center gap-x-4">
                                                <img src="{{ Storage::url($setting->value_id) }}" class="h-12 w-auto bg-gray-50 rounded shadow-sm">
                                                <input type="file" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                            </div>
                                            <p class="mt-1 text-xs text-gray-400">Current file: {{ $setting->value_id }}</p>
                                        @else
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <!-- Indonesian Value -->
                                                <div>
                                                    <label class="block text-xs text-gray-500 mb-1">Indonesia</label>
                                                    @if($setting->type === 'textarea')
                                                        <textarea name="{{ $setting->key }}[id]" rows="4"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ $setting->value_id }}</textarea>
                                                    @else
                                                        <input type="text" name="{{ $setting->key }}[id]" value="{{ $setting->value_id }}"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                                    @endif
                                                </div>

                                                <!-- English Value -->
                                                <div>
                                                    <label class="block text-xs text-gray-500 mb-1">English</label>
                                                    @if($setting->type === 'textarea')
                                                        <textarea name="{{ $setting->key }}[en]" rows="4"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">{{ $setting->value_en }}</textarea>
                                                    @else
                                                        <input type="text" name="{{ $setting->key }}[en]" value="{{ $setting->value_en }}"
                                                            class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 sm:text-sm sm:leading-6">
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="bg-gray-50 px-6 py-4 flex justify-end gap-x-3">
                    <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
                    <button type="submit"
                        class="rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">Save
                        Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection