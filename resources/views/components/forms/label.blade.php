@props([
    'class' => '',
])

<div class="my-1">
    <label class="{{ $class }}">{{ $slot }}</label>
</div>