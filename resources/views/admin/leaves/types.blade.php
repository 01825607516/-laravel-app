<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Types Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Add New Leave Type -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">➕ Add New Leave Type</h3>
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700">Leave Type Name</label>
                        <input type="text" placeholder="e.g., Sick Leave, Casual Leave" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div class="w-32">
                        <label class="block text-xs font-medium text-gray-700">Days Per Year</label>
                        <input type="number" placeholder="14" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div class="flex items-end">
                        <button class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-sm h-[38px]">
                            Save
                        </button>
                    </div>
                </div>
            </div>

            <!-- Leave Types List -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Current Leave Types</h3>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Allocated Days</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">🤢 Sick Leave</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">12 Days / Year</td>
                                <td class="px-6 py-4 whitespace-nowrap"><span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded-full font-medium">Active</span></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">🏡 Casual Leave</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">10 Days / Year</td>
                                <td class="px-6 py-4 whitespace-nowrap"><span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded-full font-medium">Active</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>