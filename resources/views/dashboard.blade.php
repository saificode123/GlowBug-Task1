<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('Platform Overview') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#f8f9fa] min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div class="bg-white rounded-[2rem] p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
                    <div>
                        <h3 class="text-gray-800 text-lg font-semibold">CS Students</h3>
                        <p class="text-gray-400 text-sm font-medium mt-1">Computer Science Dept</p>
                    </div>
                    <div class="mt-8">
                        <span class="text-7xl font-bold text-gray-800 tracking-tighter">{{ $csStudents }}</span>
                        <div class="flex items-center mt-4 text-green-500 text-sm font-bold bg-green-50 w-max px-3 py-1 rounded-full">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> 
                            Active
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
                    <div>
                        <span class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold tracking-wide">Software Engineering</span>
                        <h3 class="mt-5 text-xl font-bold text-gray-800 leading-snug">Total enrolled<br>in SE program</h3>
                    </div>
                    <div class="mt-8 flex items-end justify-between">
                        <span class="text-6xl font-bold text-gray-800 tracking-tighter">{{ $seStudents }}</span>
                        <div class="flex items-center text-orange-400 text-xs font-bold uppercase tracking-wider">
                            <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg> Focus
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
                    <div>
                        <h3 class="text-gray-800 text-lg font-semibold">Had Internship</h3>
                        <p class="text-gray-400 text-sm font-medium mt-1">Industry Experience</p>
                    </div>
                    <div class="mt-6">
                        <span class="text-5xl font-bold text-gray-800 tracking-tighter">{{ $internshipsCount }}</span>
                        
                        <div class="flex items-end space-x-3 mt-6 h-16">
                            <div class="w-8 h-8 bg-indigo-50 rounded-md"></div>
                            <div class="w-8 h-12 bg-indigo-50 rounded-md"></div>
                            <div class="w-8 h-full bg-indigo-50 rounded-md"></div>
                            <div class="w-8 h-10 bg-indigo-50 rounded-md"></div>
                            <div class="w-8 h-14 bg-indigo-500 rounded-md shadow-lg shadow-indigo-200"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300 lg:col-span-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="inline-block px-4 py-1.5 bg-gray-100 text-gray-600 rounded-full text-xs font-bold tracking-wide">Alumni Data</span>
                            <h3 class="mt-5 text-2xl font-bold text-gray-800 leading-snug">Successfully<br>Graduated Students</h3>
                        </div>
                        
                        <div class="flex -space-x-3">
                            <div class="w-12 h-12 rounded-full bg-blue-100 border-4 border-white flex items-center justify-center text-xl shadow-sm z-30">👨‍🎓</div>
                            <div class="w-12 h-12 rounded-full bg-emerald-100 border-4 border-white flex items-center justify-center text-xl shadow-sm z-20">👩‍🎓</div>
                            <div class="w-12 h-12 rounded-full bg-purple-100 border-4 border-white flex items-center justify-center text-xl shadow-sm z-10">👨‍💻</div>
                            <div class="w-12 h-12 rounded-full bg-gray-50 border-4 border-white flex items-center justify-center text-gray-600 font-bold text-sm shadow-sm z-0">+{{ $graduatesCount }}</div>
                        </div>
                    </div>
                    <div class="mt-8 flex items-center justify-between border-t border-gray-100 pt-6">
                        <div>
                            <p class="text-gray-400 text-sm font-medium">Total Alumni Count</p>
                            <span class="text-4xl font-bold text-gray-800 tracking-tighter">{{ $graduatesCount }}</span>
                        </div>
                        <a href="{{ route('students.index') }}" class="px-6 py-2.5 border-2 border-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-200 transition-colors cursor-pointer">
                            View Directory
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>