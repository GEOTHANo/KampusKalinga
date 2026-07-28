<x-layouts::app :title="__('Activity Logs')">
    <x-slot:subtitle>Monitor system events and user actions.</x-slot:subtitle>

    <div class="flex flex-col gap-6 font-sans pb-10">
        
        <!-- Toolbar -->
        <div class="bg-white rounded-2xl border border-gray-200 p-4 shadow-sm flex flex-col sm:flex-row flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4 flex-1">
                <!-- Search Input -->
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <input type="text" placeholder="Search logs..." class="w-full bg-[#f8f9fa] border border-gray-200 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1a6b5a] focus:border-transparent transition">
                </div>

                <!-- Filters -->
                <button class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                    Action Type
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
            
            <button class="inline-flex items-center gap-2 px-4 py-2 border border-[#1a6b5a] text-[#1a6b5a] rounded-lg text-sm font-bold hover:bg-teal-50 transition shadow-sm whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export Logs
            </button>
        </div>

        <!-- Admin View: Shows All Users' Activity -->
        <div class="admin-activity-view bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-[#f8f9fa] flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800">System Activity Logs</h3>
                <span class="text-xs text-gray-500 font-medium">Viewing all user actions</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white text-gray-400 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4">TIMESTAMP</th>
                            <th class="px-6 py-4">USER</th>
                            <th class="px-6 py-4">ACTION</th>
                            <th class="px-6 py-4 w-1/3">DESCRIPTION</th>
                            <th class="px-6 py-4">IP ADDRESS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Log 1 (Student) -->
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">Oct 24, 2023 09:15 AM</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                        AL
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-xs">Ana Lim</div>
                                        <div class="text-[10px] text-gray-400">Student</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100">submit_report</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">Submitted incident report INC-1024</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">192.168.1.15</td>
                        </tr>
                        <!-- Log 2 (Security) -->
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">Oct 24, 2023 09:42 AM</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                        MS
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-xs">Maria Santos</div>
                                        <div class="text-[10px] text-gray-400">Security</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-green-50 text-green-600 border border-green-100">update_status</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">Updated INC-1024 status to In Progress</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">10.0.0.52</td>
                        </tr>
                        <!-- Log 3 (Admin) -->
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">Oct 24, 2023 10:05 AM</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                        AD
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-xs">Admin User</div>
                                        <div class="text-[10px] text-gray-400">Admin</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-600 border border-orange-100">manage_user</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">Suspended user account EMP-088</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">192.168.1.10</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-white flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs text-gray-500 font-medium">Showing 1-3 of 850 logs</span>
                <div class="flex items-center gap-1">
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#1a6b5a] text-white font-bold text-xs">1</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium text-xs transition">2</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>
                </div>
            </div>
        </div>

        <!-- SuperAdmin View: Shows ONLY Admin Activity -->
        <div class="superadmin-activity-view bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-[#f8f9fa] flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800">Admin Activity Logs</h3>
                <span class="text-xs text-purple-600 font-bold bg-purple-50 px-2 py-1 rounded border border-purple-100">SuperAdmin View</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-white text-gray-400 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4">TIMESTAMP</th>
                            <th class="px-6 py-4">ADMIN USER</th>
                            <th class="px-6 py-4">ACTION</th>
                            <th class="px-6 py-4 w-1/3">DESCRIPTION</th>
                            <th class="px-6 py-4">IP ADDRESS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Log 1 (Admin) -->
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">Oct 24, 2023 10:05 AM</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                        AD
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-xs">Admin User</div>
                                        <div class="text-[10px] text-gray-400">Admin</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-orange-50 text-orange-600 border border-orange-100">manage_user</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">Suspended user account EMP-088</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">192.168.1.10</td>
                        </tr>
                        <!-- Log 2 (Admin) -->
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4 text-xs text-gray-500 font-medium whitespace-nowrap">Oct 24, 2023 11:30 AM</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-[10px] flex-shrink-0">
                                        AD
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-xs">Admin User</div>
                                        <div class="text-[10px] text-gray-400">Admin</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold bg-teal-50 text-teal-600 border border-teal-100">export_data</span>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-600">Exported monthly incident report</td>
                            <td class="px-6 py-4 text-xs text-gray-400 font-mono">192.168.1.10</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-white flex flex-wrap items-center justify-between gap-4">
                <span class="text-xs text-gray-500 font-medium">Showing 1-2 of 45 logs</span>
                <div class="flex items-center gap-1">
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition opacity-50 cursor-not-allowed"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg></button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#1a6b5a] text-white font-bold text-xs">1</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg></button>
                </div>
            </div>
        </div>

    </div>
</x-layouts::app>
