
<x-layouts.app title="Create Course">

    <div class="mx-auto w-full max-w-2xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">

        <h1 class="mb-2 text-2xl font-bold text-gray-900">
            Create Course
        </h1>

        <p class="mb-6 text-sm text-gray-500">
            Enter the details to create a new course.
        </p>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <div class="flex flex-wrap gap-3 pt-3">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer transition">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md bg-gray-200 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-300 transition">
                    Cancel
                </a>
            </div>
        </form>

    </div>

</x-layouts.app>
