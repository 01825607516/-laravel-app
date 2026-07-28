 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg mb-6">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-lg font-bold mb-4 text-gray-900">All Leave Requests</h3>
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Employee</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Duration</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Reason</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($leaves as $leave)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <div class="shrink-0">
                                            @if($leave->user && $leave->user->profile_image)
                                                <img class="h-9 w-9 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ asset('storage/' . $leave->user->profile_image) }}" alt="{{ $leave->user->name }}">
                                            @else
                                                <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-xs shadow-sm">
                                                    {{ $leave->user ? strtoupper(substr($leave->user->name, 0, 1)) : '?' }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $leave->user ? $leave->user->name : 'N/A' }}</div>
                                            <div class="text-xs text-gray-400">{{ ($leave->user && $leave->user->department) ? $leave->user->department->name : 'No Dept' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $leave->leave_type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($leave->start_date)->format('d M') }} to {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $leave->reason }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full 
                                        {{ $leave->status === 'Pending' ? 'bg-amber-100 text-amber-800' : ($leave->status === 'Approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $leave->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm flex space-x-2">
                                    @if($leave->status === 'Pending')
                                        <form action="{{ route('admin.leaves.status', $leave->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.leaves.status', $leave->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="bg-rose-600 text-white px-3 py-1 rounded text-xs hover:bg-rose-700">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">Action Taken</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-4 text-center text-gray-400">No leave requests found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>s