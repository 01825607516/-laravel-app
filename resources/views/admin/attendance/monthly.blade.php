 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Monthly Attendance Sheet') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white p-4 rounded-lg shadow-sm mb-6 border border-gray-100">
                <form action="{{ route('admin.attendance.monthly') }}" method="GET" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Month</label>
                        <select name="month" class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Year</label>
                        <select name="year" class="mt-1 block w-48 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-md font-medium text-sm transition">
                        Filter 🔍
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-sm font-semibold text-gray-700 border-r min-w-[240px] sticky left-0 bg-gray-50 z-10">Employee Name</th>
                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    <th class="px-2 py-3 text-xs font-bold text-center text-gray-500 border-r w-10">{{ sprintf('%02d', $day) }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($employees as $emp)
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900 border-r sticky left-0 bg-white shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                        <div class="flex items-center space-x-2">
                                            <div class="shrink-0">
                                                @if($emp->profile_image)
                                                    <img class="h-7 w-7 rounded-full object-cover border border-gray-200" src="{{ asset('storage/' . $emp->profile_image) }}" alt="{{ $emp->name }}">
                                                @else
                                                    <div class="h-7 w-7 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-[10px]">
                                                        {{ strtoupper(substr($emp->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="text-sm font-semibold text-gray-800">{{ $emp->name }}</span>
                                        </div>
                                    </td>

                                    @for ($day = 1; $day <= $daysInMonth; $day++)
                                        @php
                                            $currentDate = sprintf('%s-%02s-%02s', $year, $month, $day);
                                            $attendance = $emp->attendances->firstWhere('date', $currentDate);
                                        @endphp

                                        <td class="p-1 border-r text-center text-xs font-bold">
                                            @if ($attendance)
                                                @if ($attendance->status === 'Present')
                                                    <span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded" title="Checked In: {{ $attendance->check_in }}">P</span>
                                                @elseif ($attendance->status === 'Late')
                                                    <span class="text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded" title="Late Check In: {{ $attendance->check_in }}">L</span>
                                                @endif
                                            @else
                                                <span class="text-gray-300">—</span>
                                            @endif
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 flex space-x-6 text-xs text-gray-500">
                    <div><span class="text-emerald-600 bg-emerald-50 px-1.5 py-0.5 rounded font-bold">P</span> = Present</div>
                    <div><span class="text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded font-bold">L</span> = Late</div>
                    <div><span class="text-gray-300 font-bold">—</span> = No Record / Weekend / Absent</div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>