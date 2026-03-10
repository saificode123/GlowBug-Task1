<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-900 leading-tight tracking-tight">
            {{ __('Student Directory') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#f8f9fa] min-h-screen font-sans">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm rounded-[2rem] border border-slate-100">
                
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-800">All Students</h3>
                        <p class="text-sm text-slate-500 mt-1">Manage, view, and update student onboarding records.</p>
                    </div>
                    <a href="{{ route('students.create') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 px-5 rounded-xl transition-all shadow-sm flex items-center w-max cursor-pointer">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add New Student
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                                <th class="px-8 py-4 font-semibold">Student Name</th>
                                <th class="px-8 py-4 font-semibold">Contact Info</th>
                                <th class="px-8 py-4 font-semibold">Program</th>
                                <th class="px-8 py-4 font-semibold">Status</th>
                                <th class="px-8 py-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($students as $student)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                
                                <td class="px-8 py-4">
                                    <div class="font-bold text-slate-800">{{ $student->full_name }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $student->university }}</div>
                                </td>
                                
                                <td class="px-8 py-4">
                                    <div class="text-sm text-slate-600">{{ $student->email }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $student->phone }}</div>
                                </td>
                                
                                <td class="px-8 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $student->degree == 'CS' ? 'bg-blue-50 text-blue-600' : 'bg-indigo-50 text-indigo-600' }}">
                                        {{ $student->degree == 'CS' ? 'Computer Science' : 'Software Engineering' }}
                                    </span>
                                </td>

                                <td class="px-8 py-4">
                                    @if($student->is_graduated)
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 flex items-center w-max">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span> Alumni
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 flex items-center w-max">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span> Enrolled
                                        </span>
                                    @endif
                                </td>
                                
                                <td class="px-8 py-4 flex items-center justify-end space-x-2">
                                    
                                    <a href="{{ route('students.show', $student->id) }}" class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="View Profile">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    
                                    <a href="{{ route('students.edit', $student->id) }}" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Edit Record">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this student record?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer" title="Delete Record">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($students->hasPages())
                    <div class="px-8 py-5 border-t border-slate-100 bg-slate-50/50">
                        {{ $students->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>