<x-layouts.app title="Course Details">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Course Details
        </h1>

        <div class="divide-y divide-gray-200">

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-base text-gray-900">{{ $course->id }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="mt-1 text-base text-gray-900">{{ $course->description }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="mt-1 text-base text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="mt-1 text-base text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="mt-1 text-base text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Active Status</p>

                @if($course->is_active)
                    <span class="mt-2 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        Active
                    </span>
                @else
                    <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                        Inactive
                    </span>
                @endif
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-indigo-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-indigo-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
