@props(['name', 'value' => '#3b82f6'])

<div class="flex items-center space-x-4">
    <input type="color" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}"
        class="h-10 w-10 rounded-md border border-gray-300 cursor-pointer"
        oninput="document.getElementById('{{ $name }}_text').value = this.value">
    <input type="text" name="{{ $name }}_text" id="{{ $name }}_text" value="{{ $value }}"
        class="block w-24 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
        pattern="^#[0-9A-F]{6}$"
        oninput="if(/^#[0-9A-F]{6}$/i.test(this.value)) { document.getElementById('{{ $name }}').value = this.value }">
</div>
