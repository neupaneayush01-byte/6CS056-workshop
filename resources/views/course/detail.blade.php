
<x-layouts.app title="Course Details">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-500">View complete course information.</p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Course ID</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Course Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Duration</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fee</p>
                <p class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="mt-1 leading-relaxed text-gray-900">{{ $course->description }}</p>
            </div>

        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md bg-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-300">
                Back to Courses
            </a>
        </div>

    </div>

</x-layouts.app>
