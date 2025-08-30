@props([
    'name' => '',
    'action' => '',
    'method' => 'POST',
    'enctype' => false,
])
@php
    use Illuminate\Support\Str;

    $name = $name ? Str::kebab($name) : 'form';
    $action = $action ?: request()->url();
    $enctypeAttr = $enctype ? 'multipart/form-data' : null;
@endphp
<form
    {{ $attributes->except(['class', 'id', 'action', 'method', 'enctype'])->merge([
            'id' => $name,
            'action' => $action,
            'method' => strtoupper($method) == 'GET' ? 'GET' : 'POST',
            'enctype' => $enctypeAttr,
        ])->class(['form']) }}>
    @if (strtoupper($method) !== 'GET')
        @csrf
    @endif
    @if (!in_array($method, ['GET', 'POST']))
        @method($method)
    @endif
    {{ $slot ?? '' }}
</form>

