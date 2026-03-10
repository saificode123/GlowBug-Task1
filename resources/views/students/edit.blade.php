<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 leading-tight tracking-tight">
            {{ __('Update Student Record') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#f8f9fa] min-h-screen font-sans">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-100">
                
                <div class="px-8 pt-8 pb-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">Edit Profile: <span class="text-blue-600">{{ $student->full_name }}</span></h3>
                        <p class="text-sm text-slate-500 mt-1">Make changes to the student's onboarding information below.</p>
                    </div>
                    <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase">Editing</span>
                </div>

                <form method="POST" action="{{ route('students.update', $student->id) }}" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Full Name</label>
                            <input type="text" name="full_name" value="{{ $student->full_name }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ $student->email }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Phone Number</label>
                            <input type="text" name="phone" value="{{ $student->phone }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Degree Program</label>
                            <select name="degree" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="CS" {{ $student->degree == 'CS' ? 'selected' : '' }}>Computer Science (CS)</option>
                                <option value="SE" {{ $student->degree == 'SE' ? 'selected' : '' }}>Software Engineering (SE)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">University</label>
                            <input type="text" name="university" value="{{ $student->university }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Has Graduated?</label>
                            <select name="is_graduated" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="0" {{ $student->is_graduated == 0 ? 'selected' : '' }}>No, currently enrolled</option>
                                <option value="1" {{ $student->is_graduated == 1 ? 'selected' : '' }}>Yes, graduated</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Graduation Year <span class="text-slate-400 font-normal">(Optional)</span></label>
                            <input type="number" name="graduation_year" value="{{ $student->graduation_year }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Prior Internship Experience?</label>
                            <select name="had_internship" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="0" {{ $student->had_internship == 0 ? 'selected' : '' }}>No previous internship</option>
                                <option value="1" {{ $student->had_internship == 1 ? 'selected' : '' }}>Yes, has completed an internship</option>
                            </select>
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-8 pt-6 border-t border-slate-100 space-x-4">
                        <a href="{{ route('students.index') }}" class="text-slate-500 hover:text-slate-800 font-semibold transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 flex items-center cursor-pointer">
                            <span>Update Student Record</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>