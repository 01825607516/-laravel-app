<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('HR & Operations Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 text-left">
            
            <!-- Quick Analytics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">This Month Salary Expense</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">৳1,45,000</h3>
                    <span class="text-xs text-emerald-600 font-medium">↑ 4% from last month</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Average Attendance Rate</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">94.2%</h3>
                    <span class="text-xs text-indigo-600 font-medium">Excellent workspace activity</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Total Leaves Approved</p>
                    <h3 class="text-2xl font-bold text-gray-900 mt-1">8 Days</h3>
                    <span class="text-xs text-gray-400">Calculated for current month</span>
                </div>
            </div>

            <!-- Detailed Report Table Placeholder -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900">📊 Monthly Overview Report</h3>
                    <button onclick="window.print()" class="bg-gray-800 text-white text-xs px-3 py-1.5 rounded hover:bg-gray-950 transition font-medium">
                        🖨️ Export PDF / Print
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Employees</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Present</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Salary Disbursed</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-gray-700">
                            <tr>
                                <td class="px-6 py-4 font-medium">June 2026</td>
                                <td class="px-6 py-4">150</td>
                                <td class="px-6 py-4">132</td>
                                <td class="px-6 py-4 font-semibold">৳1,45,000</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 font-medium">May 2026</td>
                                <td class="px-6 py-4">148</td>
                                <td class="px-6 py-4">128</td>
                                <td class="px-6 py-4 font-semibold">৳1,40,000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>