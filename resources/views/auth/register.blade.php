@extends('auth.layout.blank')

@section('title',  __('labels.register.title') )

@section('content')
    <h2 class="text-2xl font-bold text-center mb-6">{{ __('labels.register.heading') }}</h2>

    <x-forms.form :action="route('register.submit')" method="POST">
        <x-forms.input-label id="name" name="name" type="text" label="{{ __('labels.register.name') }}" required />
        <x-forms.input-label id="email" name="email" type="email" label="{{ __('labels.register.email') }}" required />
        <x-forms.input-label id="password" name="password" type="password" label="{{ __('labels.register.password') }}" required />
        <x-forms.input-label id="password_confirmation" name="password_confirmation" type="password" label="{{ __('labels.register.confirm_password') }}" required />

        <x-forms.button :type="'submit'" variant="primary">{{ __('buttons.register') }}</x-forms.button>
    </x-forms.form>

    <p class="mt-4 text-center text-sm text-gray-600">
        {{ __('labels.register.have_account')}} 
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">{{ __('buttons.login') }}</a>
    </p>
@endsection
