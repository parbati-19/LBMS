@extends('auth.layout.blank')

@section('title', __('labels.login.title'))

@section('content')
    <h2 class="text-2xl font-bold text-center mb-6">{{ __('labels.login.heading') }}</h2>
    @if (session('success'))
            <div class="alert alert-success text-center fw-semibold" role="alert">
                {{ session('success') }}
            </div>
        @endif

    <x-forms.form :action="route('login.submit')" method="POST">
        <x-forms.input-label id="email" name="email" type="email" label="{{ __('labels.login.email') }}" />
        <x-forms.input-label id="password" name="password" type="password" label="{{ __('labels.login.password') }}" />
        
        <div class="flex items-center justify-between my-2">
            <x-forms.checkbox id="remember" name="remember" label="{{ __('labels.login.remember_me') }}" :checked="old('remember')" />
            <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                {{ __('labels.login.forgot_your_password') }}
            </a>
        </div>

        <x-forms.button variant="primary">{{ __('buttons.login') }}</x-forms.button>
    </x-forms.form>

    <p class="mt-4 text-center text-sm text-gray-600">
        {{ __('labels.login.no_account') }}
        <a href="{{ route('register') }}" class="text-blue-600 hover:underline">{{ __('buttons.register') }}</a>
    </p>
@endsection