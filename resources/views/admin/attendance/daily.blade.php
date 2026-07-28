 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daily Attendance') }} - {{ now()->format('d M, Y') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-900">Today's Employee Attendance Status</h3>
                
                <table class="min-w-full divide-y divide-gray-200 w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Employee</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Department</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Designation</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Check In</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Check Out</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($attendances as $att)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <div class="shrink-0">
                                            @if($att->user && $att->user->profile_image)
                                                <img class="h-9 w-9 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ asset('storage/' . $att->user->profile_image) }}" alt="{{ $att->user->name }}">
                                            @else
                                                <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-xs shadow-sm">
                                                    {{ $att->user ? strtoupper(substr($att->user->name, 0, 1)) : '?' }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $att->user ? $att->user->name : 'N/A' }}</div>
                                            <div class="text-xs text-gray-400">{{ $att->user ? $att->user->email : '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ ($att->user && $att->user->department) ? $att->user->department->name : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ ($att->user && $att->user->designation) ? $att->user->designation->name : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    {{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('h:i A') : '--:--' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    {{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('h:i A') : 'Not Checked Out Yet' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($att->status === 'Present')
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">Present</span>
                                    @elseif($att->status === 'Late')
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">Late</span>
                                    @else
                                        <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-100 text-rose-800">Absent</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400">
                                    No attendance records found for today yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>