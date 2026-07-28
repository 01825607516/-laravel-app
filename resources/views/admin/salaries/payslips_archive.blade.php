<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Payslips Archive') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- পে-স্লিপ লিস্ট টেবিল -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 text-left">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-900">🧾 All Generated Payslips</h3>
                    <p class="text-xs text-gray-500">You can view or print official receipts from here.</p>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Receipt ID</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Employee Name</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Salary Month</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Net Amount</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                        @forelse($salaries as $sal)
                            <tr>
                                <td class="px-6 py-4 font-mono text-xs text-indigo-600 font-bold">
                                    #PAY-{{ $sal->id }}
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $sal->user->name }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $sal->month }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800">
                                    ৳{{ number_format($sal->net_salary) }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.salaries.payslip', $sal->id) }}" target="_blank" class="inline-flex items-center bg-gray-800 text-white text-xs px-3 py-1.5 rounded hover:bg-gray-950 transition font-medium">
                                        🖨️ View & Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-400">No payslips found in the system.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>