@props(['id', 'name', 'label' => '', 'value' => '1', 'checked' => false])

<div class="flex items-center space-x-2">
    <input 
        type="checkbox" 
        id="{{ $id }}" 
        name="{{ $name }}" 
        value="{{ $value }}" 
        @checked($checked)
        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
    >
    <label for="{{ $id }}" class="text-sm text-gray-700">
        {{ ucfirst($label) }}
    </label>
</div>
