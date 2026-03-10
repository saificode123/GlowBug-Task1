<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 leading-tight tracking-tight">
            {{ __('Add New Student') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#f8f9fa] min-h-screen font-sans">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-100">
                
                <div class="px-8 pt-8 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-bold text-slate-800">Student Profile Details</h3>
                    <p class="text-sm text-slate-500 mt-1">Please fill out the onboarding information below. All fields are required unless stated otherwise.</p>
                </div>

                <form method="POST" action="{{ route('students.store') }}" class="p-8">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Full Name</label>
                            <input type="text" name="full_name" placeholder="e.g. John Doe" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Email Address</label>
                            <input type="email" name="email" placeholder="john@example.com" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Phone Number</label>
                            <input type="text" name="phone" placeholder="+1 (555) 000-0000" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Degree Program</label>
                            <select name="degree" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="" disabled selected>Select a degree...</option>
                                <option value="CS">Computer Science (CS)</option>
                                <option value="SE">Software Engineering (SE)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">University</label>
                            <input type="text" name="university" placeholder="e.g. Capital University" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Has Graduated?</label>
                            <select name="is_graduated" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="0">No, currently enrolled</option>
                                <option value="1">Yes, graduated</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Graduation Year <span class="text-slate-400 font-normal">(Optional)</span></label>
                            <input type="number" name="graduation_year" placeholder="e.g. 2026" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-slate-700 text-sm font-semibold mb-2">Prior Internship Experience?</label>
                            <select name="had_internship" class="w-full border border-slate-200 rounded-xl px-4 py-3 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-700" required>
                                <option value="0">No previous internship</option>
                                <option value="1">Yes, has completed an internship</option>
                            </select>
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-8 pt-6 border-t border-slate-100 space-x-4">
                        <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-slate-800 font-semibold transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 flex items-center cursor-pointer">
                            <span>Save Student Record</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>