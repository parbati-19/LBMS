@props([
    'name' => '', 
    'id' => '',
    'type' => 'text', 
    'label' => null, 
    'class' => '', 
    'autocomplete' => '', 
    'placeholder' => '', 
    'value' => '', 
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'step' => null,
    'min' => null,
    'max' => null,
])

@php
    use Illuminate\Support\Str;

    $name = $name ?: Str::snake($label);
    $hasError = $errors->has($name);
@endphp

<div class="mb-4">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        @if($required) required @endif
        @if($readonly) readonly @endif
        @if($disabled) disabled @endif
        @if(!is_null($step)) step="{{ $step }}" @endif
        @if(!is_null($min)) min="{{ $min }}" @endif
        @if(!is_null($max)) max="{{ $max }}" @endif
        class="my-1 p-2 block w-full shadow-sm sm:text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 {{ $hasError ? 'border-red-500' : 'border-gray-300' }} {{ $class }}"
        {{ $attributes }}
    >

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror