@extends('layout.app')

@section('title')
    <title>Verify OTP</title>
@endsection

@section('content')
    <section class="relative min-h-screen overflow-hidden bg-slate-950 py-12">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero1.avif') }}" alt="OTP Verification Background"
                class="h-full w-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/80 via-slate-900/85 to-black/90"></div>
        </div>

        <div class="relative mx-auto mt-24 grid max-w-6xl items-center gap-10 px-6 md:grid-cols-2">
            <div class="text-white">
                <p
                    class="inline-flex rounded-full border border-indigo-400/40 bg-indigo-500/10 px-4 py-1 text-sm font-medium text-indigo-200">
                    Email Verification
                </p>
                <h1 class="mt-5 text-4xl font-bold leading-tight md:text-5xl">
                    Confirm Your Login,
                    <span class="text-indigo-300">Secure Your Account.</span>
                </h1>
                <p class="mt-5 max-w-lg text-base text-slate-200/90">
                    We sent a 6-digit OTP to your email. Enter it below to verify your identity and continue.
                </p>
                <div class="mt-8 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full bg-white/10 px-4 py-2">6-Digit Code</span>
                    <span class="rounded-full bg-white/10 px-4 py-2">Quick Verification</span>
                    <span class="rounded-full bg-white/10 px-4 py-2">Protected Access</span>
                </div>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/95 p-8 shadow-2xl backdrop-blur">
                <h2 class="text-2xl font-bold text-gray-900">Verify OTP</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Enter the code sent to
                    <span
                        class="font-semibold text-gray-800">{{ session('otp_email') ?? (old('email') ?? 'your email') }}</span>.
                </p>

                @if (session('status'))
                    <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('message'))
                    <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ session('message') }}
                    </div>
                @endif

                @if (session('otp_error'))
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ session('otp_error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/otp/verify') }}" class="mt-6 space-y-5">
                    @csrf

                    <input type="hidden" name="email" value="{{ session('otp_email') ?? old('email') }}">
                    <input id="otp" type="hidden" name="otp" value="{{ old('otp') }}">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">6-Digit OTP Code</label>
                        <div class="flex items-center gap-2 sm:gap-3">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14"
                                autocomplete="one-time-code">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14">
                            <input type="text" maxlength="1" inputmode="numeric"
                                class="otp-box h-12 w-12 rounded-lg border border-gray-300 text-center text-lg font-semibold text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 sm:h-14 sm:w-14">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">
                            Code expires in 5 minutes.
                        </p>
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white transition hover:bg-indigo-700">
                        Verify & Continue
                    </button>
                </form>

                <form method="POST" action="{{ url('/otp/resend') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('otp_email') ?? old('email') }}">

                    <button type="submit"
                        class="w-full rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2.5 font-semibold text-indigo-700 transition hover:bg-indigo-100">
                        Resend OTP
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        (() => {
            const boxes = Array.from(document.querySelectorAll('.otp-box'));
            const hiddenOtp = document.getElementById('otp');
            const oldOtp = hiddenOtp?.value ?? '';

            const syncOtp = () => {
                if (!hiddenOtp) return;
                hiddenOtp.value = boxes.map((box) => box.value).join('');
            };

            if (oldOtp.length) {
                boxes.forEach((box, index) => {
                    box.value = oldOtp[index] ?? '';
                });
            }

            boxes.forEach((box, index) => {
                box.addEventListener('input', (event) => {
                    event.target.value = event.target.value.replace(/\D/g, '').slice(0, 1);
                    syncOtp();
                    if (event.target.value && boxes[index + 1]) {
                        boxes[index + 1].focus();
                    }
                });

                box.addEventListener('keydown', (event) => {
                    if (event.key === 'Backspace' && !box.value && boxes[index - 1]) {
                        boxes[index - 1].focus();
                    }
                });

                box.addEventListener('paste', (event) => {
                    const pasted = (event.clipboardData || window.clipboardData).getData('text')
                        .replace(/\D/g, '');
                    if (!pasted) return;

                    event.preventDefault();
                    pasted.slice(0, boxes.length).split('').forEach((digit, digitIndex) => {
                        boxes[digitIndex].value = digit;
                    });

                    syncOtp();
                    const nextIndex = Math.min(pasted.length, boxes.length - 1);
                    boxes[nextIndex].focus();
                });
            });

            syncOtp();
        })();
    </script>
@endsection
