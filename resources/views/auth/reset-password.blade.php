@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="w-full sm:max-w-md px-6 py-4 bg-white dark:bg-gray-800 shadow-md overflow-hidden sm:rounded-lg">
        <div class="flex justify-center">
            <x-application-logo class="h-20 w-auto fill-current text-gray-500" />
        </div>

        <div class="mt-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Forgot your password?</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                No problem. Just let us know your email address and we will email you a password reset link.
            </p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email
                    address</label>
                <div class="mt-1">
                    <input id="email" name="email" type="email" required autocomplete="email"
                        class="block w-full appearance-none rounded-md border border-gray-300 dark:border-gray-600 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit"
                    class="flex w-full justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Email Password Reset Link
                </button>
            </div>
        </form>
    </div>
@endsection
