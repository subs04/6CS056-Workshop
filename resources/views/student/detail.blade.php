<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Student Details
        </h1>

        <div class="divide-y divide-gray-200">

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">ID</p>
                <p class="mt-1 text-base text-gray-900">{{ $student->id }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Name</p>
                <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Email</p>
                <p class="mt-1 text-base text-gray-900">{{ $student->email }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Phone</p>
                <p class="mt-1 text-base text-gray-900">{{ $student->phone }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="mt-1 text-base text-gray-900">{{ $student->address }}</p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="mt-1 text-base text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <div class="py-4">
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="mt-1 text-base text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        {{-- Action Buttons --}}
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-indigo-600 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-indigo-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
