@extends('customer.layout.customerLayout')

@section('title')
    <title>Account Settings</title>
@endsection()

@section('customerContent')
    <section class="py-12 bg-gray-50 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-6 space-y-8">


            <div class="grid lg:grid-cols-2 gap-8">
                <div class="rounded-2xl bg-white border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900">Profile Information</h2>

                    @if (session('customer_status'))
                        <div
                            class="mt-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm">
                            {{ session('customer_status') }}
                        </div>
                    @endif

                    <form action="{{ route('customer.settings.profile') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('name')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('email')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="rounded-lg bg-indigo-600 text-white px-6 py-2.5 font-semibold hover:bg-indigo-700 transition">
                            Save Profile
                        </button>
                    </form>
                </div>

                <div class="rounded-2xl bg-white border border-gray-200 shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900">Change Password</h2>

                    <form action="{{ route('customer.settings.password') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Current Password</label>
                            <input type="password" name="current_password"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('current_password')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">New Password</label>
                            <input type="password" name="password"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('password')
                                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>

                        <button type="submit"
                            class="rounded-lg bg-slate-900 text-white px-6 py-2.5 font-semibold hover:bg-slate-700 transition">
                            Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
