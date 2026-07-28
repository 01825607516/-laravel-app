  <div class="flex flex-col w-64 bg-gray-900 min-h-screen text-gray-300 shadow-xl">
    <!-- Brand Title -->
    <div class="flex items-center justify-center h-16 bg-gray-950 font-bold text-white text-xl border-b border-gray-800">
        👑 MR ADMIN PANEL
    </div>

    <!-- Nav Items -->
    <div class="flex flex-col flex-1 overflow-y-auto p-4 space-y-6">
        
        <!-- Main Dashboard -->
        <div>
            <p class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Main</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-2 py-2 mt-2 text-sm font-medium rounded-md hover:bg-gray-800 hover:text-white transition">
                📊 Dashboard
            </a>
        </div>

        <!-- Core HR -->
        <div>
            <p class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Core HR</p>
            <div class="mt-2 space-y-1">
                 <!-- CORE HR সেকশনটি এভাবে আপডেট করুন -->
                 <a href="{{ route('admin.employees.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">👤 Employee List</a>
                <a href="{{ route('admin.employees.create') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">➕ Add Employee</a>
                <a href="{{ route('departments.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">🏢 Department List</a>
                
              <a href="{{ route('designations.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">🏷️ Designation List</a>
            </div>
        </div>

        <!-- Attendance & Leaves -->
        <div>
            <p class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Attendance & Leaves</p>
            <div class="mt-2 space-y-1">
                <a href="{{ route('admin.attendance.daily') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">📅 Daily Attendance</a>
                <a href="{{ route('admin.attendance.monthly') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">📊 Monthly Attendance</a>
                <a href="{{ route('admin.leaves.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">⏳ Pending Requests</a>
                <a href="{{ route('admin.leaves.types') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white transition">🌴 Leave Types</a>
            </div>
        </div>

          <!-- Operations -->
    <div>
        <p class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Operations</p>
        <div class="mt-2 space-y-1">
            <a href="{{ route('admin.tasks.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">📝 Task List</a>
            <a href="{{ route('admin.tasks.create') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">🎯 Assign Task</a>
             <a href="{{ route('admin.salaries.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">💵 Salary List</a>
    <a href="{{ route('admin.salaries.archive') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white">🧾 Payslip</a>
        </div>
    </div>

        <!-- System & Reports -->
        <!-- System & Reports -->
        <div>
            <p class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">System & Reports</p>
            <div class="mt-2 space-y-1">
                <a href="{{ route('admin.reports.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white transition">📈 HR Reports</a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-2 py-1.5 text-sm rounded-md hover:bg-gray-800 text-gray-400 hover:text-white transition">⚙️ System Settings</a>
            </div>
        </div>

    </div>
</div>