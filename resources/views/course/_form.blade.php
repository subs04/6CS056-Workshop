@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<div class="space-y-5">

    {{-- Course Name --}}
    <x-form-input
        name="name"
        label="Name"
        :value="$course->name"
    />

    {{-- Description --}}
    <x-form-textarea
        name="description"
        label="Description"
        :value="$course->description"
    />

    {{-- Duration --}}
    <x-form-input
        name="duration"
        label="Duration (weeks)"
        type="number"
        min="1"
        :value="$course->duration"
    />

    {{-- Fee --}}
    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        step="0.01"
        min="0"
        :value="$course->fee"
    />

    {{-- Difficulty --}}
    <div class="w-full">

        <label for="difficulty"
               class="mb-2 block text-sm font-medium text-gray-700">
            Difficulty
        </label>

        <select
            id="difficulty"
            name="difficulty"
            class="block w-full rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

            @foreach(['Easy', 'Medium', 'Hard'] as $level)

                <option
                    value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty) === $level)
                >
                    {{ $level }}
                </option>

            @endforeach

        </select>

        @error('difficulty')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror

    </div>

    {{-- Active Checkbox --}}
    <div class="flex items-center gap-3">

        <input type="hidden" name="is_active" value="0">

        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
        >

        <label for="is_active"
               class="text-sm font-medium text-gray-700">
            Active
        </label>

    </div>

</div>
