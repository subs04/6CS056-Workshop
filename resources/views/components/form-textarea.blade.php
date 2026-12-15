@props(['name', 'label', 'value' => ''])

<div class="w-full">

    {{-- Textarea Label --}}
    <label
        for="{{ $name }}"
        class="mb-2 block text-sm font-medium text-gray-700"
    >
        {{ $label }}
    </label>

    {{-- Textarea Field --}}
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes }}
        rows="3"
        class="block w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
    >{{ old($name, $value) }}</textarea>

    {{-- Validation Error --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
