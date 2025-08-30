@extends('auth.layout.blank')

@section('title',  __('labels.forgot_password.title') )

@section('content')
    <h2 class="text-2xl font-bold text-center mb-6">{{ __('labels.forgot_password.heading') }}</h2>

    <x-forms.form :action="route('password.email')" method="POST">
        <x-forms.input-label id="email" name="email" type="email" label="{{ __('labels.forgot_password.email') }}" required />

        <x-forms.button :type="'submit'" variant="primary">{{ __('buttons.send_reset_link') }}</x-forms.button>
    </x-forms.form>

    <p class="mt-4 text-center text-sm text-gray-600">
        {{ __('labels.forgot_password.remembered_password') }}
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">{{ __('buttons.login') }}</a>
    </p>
@endsection
