@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
    <div class="w-full sm:max-w-md px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
        <div class="flex justify-center">
            <x-application-logo class="h-20 w-auto fill-current text-gray-500" />
        </div>

        <div class="mt-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Verify Your Email Address</h2>
        </div>

        <div class="mt-6 text-sm text-gray-600 dark:text-gray-400">
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <p class="mb-4">
                Thanks for signing up! Before getting started, could you verify your email address by clicking on the link
                we just emailed to you?
            </p>

            <p class="mb-4">
                If you didn't receive the email, we will gladly send you another.
            </p>

            <div class="mt-6 flex items-center justify-between">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="text-blue-600 hover:text-blue-500 dark:hover:text-blue-400 font-medium">
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-gray-500 dark:hover:text-gray-400 font-medium">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
