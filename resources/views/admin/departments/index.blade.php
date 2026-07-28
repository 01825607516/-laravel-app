 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Department Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Add New Department Form -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Add New Department</h3>
                <!-- আপনার বর্তমান ফর্মের অ্যাকশন রুটটি এখানে দিন -->
                <form action="{{ route('departments.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-xs font-medium text-gray-700">Department Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition shadow-sm h-[38px]">
                            Add
                        </button>
                    </div>
                </form>
            </div>

            <!-- Department List Table -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-left">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Department List</h3>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department Name</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm text-gray-700">
                            @forelse($departments as $key => $dept)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-500">
                                        {{ $key + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-900">
                                        {{ $dept->name }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-gray-400">No departments added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>