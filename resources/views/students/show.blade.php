<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Details') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm hover:shadow-md rounded-2xl p-8 border border-slate-100">
                
                <div class="border-b border-gray-200 pb-4 mb-4 flex justify-between items-center">
                    <h3 class="text-2xl font-bold text-gray-800">{{ $student->full_name }}</h3>
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-sm font-bold">{{ $student->degree }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Email</p>
                        <p class="text-lg text-gray-800">{{ $student->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Phone</p>
                        <p class="text-lg text-gray-800">{{ $student->phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">University</p>
                        <p class="text-lg text-gray-800">{{ $student->university }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Status</p>
                        <p class="text-lg text-gray-800">
                            {{ $student->is_graduated ? 'Graduated in ' . $student->graduation_year : 'Currently Enrolled' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Experience</p>
                        <p class="text-lg text-gray-800">
                            {{ $student->had_internship ? 'Completed Internship' : 'No Internship Yet' }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end space-x-3">
                    <a href="{{ route('students.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">Back to List</a>
                    <a href="{{ route('students.edit', $student->id) }}" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold">Edit Student</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>