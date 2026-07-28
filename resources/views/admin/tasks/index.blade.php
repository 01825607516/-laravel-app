 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Assigned Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Task List</h3>
                    <a href="{{ route('admin.tasks.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">➕ Assign New Task</a>
                </div>
                
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Employee</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Task Title</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Due Date</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tasks as $task)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <div class="shrink-0">
                                            @if($task->user && $task->user->profile_image)
                                                <img class="h-9 w-9 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ asset('storage/' . $task->user->profile_image) }}" alt="{{ $task->user->name }}">
                                            @else
                                                <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-xs shadow-sm">
                                                    {{ $task->user ? strtoupper(substr($task->user->name, 0, 1)) : '?' }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $task->user ? $task->user->name : 'N/A' }}</div>
                                            @if($task->user && $task->user->email)
                                                <div class="text-xs text-gray-400">{{ $task->user->email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <span class="font-bold text-gray-800">{{ $task->title }}</span><br>
                                    <span class="text-xs text-gray-400">{{ $task->description }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ \Carbon\Carbon::parse($task->due_date)->format('d M, Y') }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full 
                                        {{ $task->status === 'Pending' ? 'bg-amber-100 text-amber-800' : ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-4 text-center text-gray-400">No tasks assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>