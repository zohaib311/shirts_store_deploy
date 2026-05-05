@extends('layout.app')

@section('title')
    <title>Register</title>
@endsection

@section('content')
    <section class="relative min-h-screen overflow-hidden bg-slate-950 py-12">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.avif') }}" alt="ShirtStore Background"
                class="h-full w-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/80 via-slate-900/85 to-black/90"></div>
        </div>

        <div class="relative mx-auto grid max-w-6xl items-center mt-28 gap-10 px-6 md:grid-cols-2">
            <div class="text-white">
                <p
                    class="inline-flex rounded-full border border-indigo-400/40 bg-indigo-500/10 px-4 py-1 text-sm font-medium text-indigo-200">
                    Join ShirtStore Today
                </p>
                <h1 class="mt-5 text-4xl font-bold leading-tight md:text-5xl">
                    Create Your Account,
                    <span class="text-indigo-300">Own Your Style.</span>
                </h1>
                <p class="mt-5 max-w-lg text-base text-slate-200/90">
                    Register now to get personalized recommendations, smooth checkout, and access to upcoming collections.
                </p>
                <div class="mt-8 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full bg-white/10 px-4 py-2">Member Discounts</span>
                    <span class="rounded-full bg-white/10 px-4 py-2">New Arrival Alerts</span>
                    <span class="rounded-full bg-white/10 px-4 py-2">Easy Returns</span>
                </div>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/95 p-8 shadow-2xl backdrop-blur">
                <h2 class="text-2xl font-bold text-gray-900">Register</h2>
                <p class="mt-1 text-sm text-gray-600">Create your account in a few steps.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action={{ route('registerSave') }} class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Full Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                            placeholder="Enter your full name" required />
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                            placeholder="you@example.com" required />
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Password</label>
                        <input id="password" name="password" type="password"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                            placeholder="Create a strong password" required />
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Confirm
                            Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                            placeholder="Re-enter password" required />
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white transition hover:bg-indigo-700">
                        Create Account
                    </button>
                </form>
                <div class="flex items-center flex-wrap w-full gap-3">
                    <a href="{{ route('getRequest') }}" type="submit"
                        class=" text-center my-6 w-56 rounded-lg bg-red-600 px-4 py-2.5 font-semibold text-white transition hover:bg-red-800">
                        Continue with Google
                    </a>
                    <a href="{{ route('getFacebookRequest') }}" type="submit"
                        class="text-center my-6 w-57 rounded-lg bg-blue-600 px-4 py-2.5 font-semibold text-white transition hover:bg-blue-800">
                        Continue with Facebook
                    </a>
                </div>

                <p class="mt-6 text-center text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ url('/login') }}" wire:navigate class="font-semibold text-indigo-600 hover:underline">Login
                        here</a>
                </p>
            </div>
        </div>
    </section>
@endsection
