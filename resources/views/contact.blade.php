@extends('layouts.app')

@section('title', __('Contact Us'))
@section('meta_description', __('Get in touch with us for any inquiries or to start a project.'))

@section('content')
    <div class="bg-primary-600 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-pattern opacity-10"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.2\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>
        <div class="container-custom relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-heading mb-4">{{ __('Contact Us') }}</h1>
            <p class="text-xl text-primary-100 max-w-2xl mx-auto">
                {{ __('Have a question or want to work together? We\'d love to hear from you.') }}</p>
        </div>
    </div>

    <div class="section bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-24">

                <!-- Contact Info -->
                <div>
                    <h2 class="text-3xl font-bold font-heading mb-8">{{ __('Get In Touch') }}</h2>
                    <p class="text-gray-600 mb-10 leading-relaxed">
                        {{ __('Fill out the form and our team will get back to you within 24 hours. We are ready to answer all your questions and help you find the best solution for your business.') }}
                    </p>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div
                                class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center text-primary-600 mr-4 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">{{ __('Our Office') }}</h4>
                                <p class="text-gray-600">{{ \App\Models\Setting::get('company_address') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div
                                class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center text-primary-600 mr-4 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">{{ __('Email Us') }}</h4>
                                <p class="text-gray-600"><a href="mailto:{{ \App\Models\Setting::get('company_email') }}"
                                        class="hover:text-primary-600 transition-colors">{{ \App\Models\Setting::get('company_email') }}</a>
                                </p>
                                <p class="text-sm text-gray-500 mt-1">{{ __('We usually reply within 24 hours') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div
                                class="w-12 h-12 rounded-lg bg-primary-100 flex items-center justify-center text-primary-600 mr-4 flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 mb-1">{{ __('Call Us') }}</h4>
                                <p class="text-gray-600"><a href="tel:{{ \App\Models\Setting::get('company_phone') }}"
                                        class="hover:text-primary-600 transition-colors">{{ \App\Models\Setting::get('company_phone') }}</a>
                                </p>
                                <p class="text-sm text-gray-500 mt-1">{{ __('Mon-Fri from 9am to 6pm') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Google Maps (Embedded) -->
                    <div class="mt-10 rounded-xl overflow-hidden h-64 shadow-md">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.28317802877!2d106.75628522368165!3d-6.229569450379462!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Special%20Capital%20Region%20of%20Jakarta!5e0!3m2!1sen!2sid!4v1647844005851!5m2!1sen!2sid"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-gray-50 rounded-2xl p-8 md:p-10 shadow-lg border border-gray-100">
                    <h3 class="text-2xl font-bold font-heading mb-6">{{ __('Send a Message') }}</h3>

                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                            <p class="font-bold">{{ __('Success!') }}</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Your Name') }}
                                    <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    class="form-input w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200 transition-shadow"
                                    placeholder="John Doe">
                                @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Address') }} <span
                                        class="text-red-500">*</span></label>
                                <input type="email" name="email" id="email" required
                                    class="form-input w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200 transition-shadow"
                                    placeholder="john@example.com">
                                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('Phone Number') }}</label>
                                <input type="text" name="phone" id="phone"
                                    class="form-input w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200 transition-shadow"
                                    placeholder="+62 812 3456 7890">
                                @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="subject"
                                    class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                                <input type="text" name="subject" id="subject"
                                    class="form-input w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200 transition-shadow"
                                    placeholder="Project Inquiry">
                                @error('subject') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Message') }}
                                <span class="text-red-500">*</span></label>
                            <textarea name="message" id="message" rows="5" required
                                class="form-textarea w-full rounded-md border-gray-300 focus:border-primary-500 focus:ring focus:ring-primary-200 transition-shadow"
                                placeholder="{{ __('Tell us about your project or inquiry...') }}"></textarea>
                            @error('message') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <button type="submit"
                                class="btn btn-primary w-full justify-center md:w-auto px-8 py-3 rounded-md text-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                                {{ __('Send Message') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection