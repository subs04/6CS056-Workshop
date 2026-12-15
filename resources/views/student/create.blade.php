<x-layouts.app title="Create Student">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Create Student
        </h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-6">

            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Create Student
                </button>

                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
