@extends('layout.app')

@section('content')
    <section class="bg-gray-50 min-h-[60vh] py-8">
        <div class="max-w-7xl mx-auto px-6">
            @include('customer.partials.nav')

            <div class="mt-6">
                @yield('customerContent')
            </div>
        </div>
    </section>
@endsection
