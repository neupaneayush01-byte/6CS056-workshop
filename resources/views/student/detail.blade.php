
<x-layouts.app title="Student Details">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Student Details</h1>
        <p class="mt-1 text-sm text-gray-500">View complete student information.</p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Student ID</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->address }}</p>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md bg-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-300">
                Back to Students
            </a>
        </div>

    </div>

</x-layouts.app>
