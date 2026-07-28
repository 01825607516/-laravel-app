 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Salary Management') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-100 text-emerald-700 p-4 rounded-lg text-left">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">💵 Pay / Generate Salary</h3>
                <form action="{{ route('admin.salaries.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-700">Employee</label>
                        <select name="user_id" required class="mt-1 block w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1.5">
                            <option value="">-- Choose --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700">Month</label>
                        <select name="month" required class="mt-1 block w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1.5">
                            <option value="January 2026">January 2026</option>
                            <option value="February 2026">February 2026</option>
                            <option value="March 2026">March 2026</option>
                            <option value="April 2026">April 2026</option>
                            <option value="May 2026">May 2026</option>
                            <option value="June 2026" selected>June 2026</option>
                            <option value="July 2026">July 2026</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700">Basic Salary (৳)</label>
                        <input type="number" name="basic_salary" required placeholder="30000" class="mt-1 block w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1.5">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700">Allowance / Bonus (৳)</label>
                        <input type="number" name="allowance" value="0" class="mt-1 block w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1.5">
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-indigo-600 text-white text-sm font-medium py-2 rounded-md hover:bg-indigo-700 transition shadow-sm">Disburse Salary</button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Salary History & Payslips</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Employee</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Month</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Net Salary</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm">
                        @forelse($salaries as $sal)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <div class="shrink-0">
                                            @if($sal->user && $sal->user->profile_image)
                                                <img class="h-9 w-9 rounded-full object-cover border border-gray-200 shadow-sm" src="{{ asset('storage/' . $sal->user->profile_image) }}" alt="{{ $sal->user->name }}">
                                            @else
                                                <div class="h-9 w-9 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold text-xs shadow-sm">
                                                    {{ $sal->user ? strtoupper(substr($sal->user->name, 0, 1)) : '?' }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $sal->user ? $sal->user->name : 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $sal->month }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">৳{{ number_format($sal->net_salary) }}</td>
                                <td class="px-6 py-4"><span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded-full text-xs font-semibold">Paid</span></td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.salaries.payslip', $sal->id) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 font-medium">🧾 View Payslip</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-400">No salary records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>