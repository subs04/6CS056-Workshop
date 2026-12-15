<x-layouts.app title="Edit Student">

    {{-- Page Heading --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            Edit Student
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Update the information of this student.
        </p>
    </div>

    {{-- Edit Student Card --}}
    <div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="mb-6 border-b border-gray-200 pb-4">
            <h2 class="text-xl font-semibold text-gray-800">
                Student Information
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Edit the student details below.
            </p>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf

            @method('PUT')

            {{-- Student Form Fields --}}
            <div class="space-y-5">

                <x-students.form :student="$student" />

            </div>

            {{-- Form Actions --}}
            <div class="mt-8 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">

                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Update Student
                </button>

                <a
                    href="{{ route('students.show', $student) }}"
                    class="rounded-md border border-gray-300 bg-white px-6 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100"
                >
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
