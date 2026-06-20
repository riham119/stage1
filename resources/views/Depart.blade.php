<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - StaffManager</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .sidebar {
      width: 240px;
      min-width: 240px;
      background: #000000;
      color: #a3a3a3;
      display: flex;
      flex-direction: column;
    }
    </style>
</head>
<body class="bg-gray-50 h-screen overflow-hidden">
   
    <div class="flex h-screen overflow-hidden">
          
        <!-- Sidebar -->
        <aside style="  background: #000000;" class="w-64 bg-[#111111] flex flex-col flex-shrink-0">
            <!-- Logo -->
            <div class="p-6 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-lime-400 flex items-center justify-center">
                    <i class="ri-user-settings-line text-lg text-black"></i>
                </div>
                <div>
                    <h1 class="text-white font-semibold text-base leading-tight">StaffManager</h1>
                    <p class="text-gray-500 text-[10px] uppercase tracking-wider">HR System</p>
                </div>
            </div>
            <!-- Main Menu -->
            <div class="px-4 mt-2">
                <p class="text-gray-600 text-[10px] uppercase tracking-wider font-medium px-3 mb-2">Main Menu</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        <i class="ri-dashboard-line text-lg"></i>
                        Dashboard
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        <i class="ri-team-line text-lg"></i>
                        Employees
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium bg-lime-400 text-black transition-all">
                        <i class="ri-building-line text-lg"></i>
                        Departments
                    </a>
                    <a href="{{ route('attendance')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        <i class="ri-calendar-check-line text-lg"></i>
                        Attendance
                    </a>
                </nav>
            </div>
            <!-- User profile at bottom -->
            
        </aside>
        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header -->
                <!-- Search -->
               
                <!-- Right actions -->
                
            <!-- Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Title Row -->
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Departments</h2>
                        <p class="text-sm text-gray-500 mt-0.5">Organize your teams and departments</p>
                    </div>
                    <button onclick="openModal()" class="flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
                        <i class="ri-add-line text-lg"></i>
                        New Department
                    </button>
                </div>
                <!-- Success Message -->
                <div id="successToast" class="hidden mb-4 bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-3 flex items-center gap-2">
                    <i class="ri-check-line text-emerald-500"></i>
                    <span class="text-sm text-emerald-700" id="successText">Department created successfully!</span>
                </div>
                <!-- Department Cards -->
                <div id="departmentCards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6"></div>
                <!-- Department Distribution -->
                
            </div>
        </main>
    </div>
    <!-- Add Department Modal -->
    <div id="modal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/40" onclick="closeModal()"></div>
        <!-- Modal -->
        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Add New Department</h3>
                <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-colors">
                    <i class="ri-close-line text-gray-500"></i>
                </button>
            </div>
            <!-- Form -->
  <form action="/departments" method="POST" class="px-6 py-4">
    @csrf

    <!-- Error Message -->
    <div id="errorMsg" class="hidden mb-4 bg-red-50 border border-red-200 rounded-lg px-3 py-2 flex items-center gap-2">
        <i class="ri-error-warning-line text-red-500 text-sm"></i>
        <span class="text-sm text-red-600" id="errorText"></span>
    </div>

    <!-- Success Message in Modal -->
    <div id="modalSuccess" class="hidden mb-4 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 flex items-center gap-2">
        <i class="ri-check-line text-emerald-500 text-sm"></i>
        <span class="text-sm text-emerald-700">Department created successfully!</span>
    </div>

    <div class="space-y-4">

        <!-- Department Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department Name</label>
            <input type="text" id="deptName" name="department_name"
                placeholder="e.g. Sales, Engineering..."
                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-lime-300 focus:border-transparent">
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea id="deptDesc" name="description" rows="3" maxlength="500"
                placeholder="What does this department do?"
                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-lime-300 focus:border-transparent resize-none"></textarea>

            <p class="text-xs text-gray-400 mt-1 text-right">
                <span id="charCount">0</span>/500
            </p>
        </div>

        <!-- Members -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Number of Members</label>
            <input type="number" id="deptMembers" name="number_of_members" min="1" value="1"
                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-lime-300 focus:border-transparent">
        </div>

        <!-- Manager -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Department Manager</label>
            <input type="text" id="deptManager" name="department_manager"
                placeholder="Full name of the manager"
                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-lime-300 focus:border-transparent">
        </div>

        <!-- Color -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Department Color</label>

            <div id="colorPicker" class="flex flex-wrap gap-2"></div>

            <input type="hidden" id="selectedColor" name="icon_color" value="bg-orange-400">
            <input type="hidden" id="selectedBarColor" name="bar_color" value="bg-orange-400">
        </div>

    </div>

    <!-- Actions -->
    <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">

       

        <button type="submit"
            class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium rounded-lg transition-colors">
            Create Department
        </button>

    </div>
</form>
        </div>
    </div>
 <script>
    // DATA FROM LARAVEL
    let departments = @json($departments);

    function renderCards() {
        const container = document.getElementById('departmentCards');

        if (!departments.length) {
            container.innerHTML = `<p class="text-gray-500">No departments found</p>`;
            return;
        }

        container.innerHTML = departments.map(dept => `
            <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-md transition-shadow cursor-pointer">
                
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-3 h-3 rounded-full ${dept.icon_color}"></div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">
                            ${dept.department_name}
                        </h3>
                        <p class="text-xs text-gray-500">
                            ${dept.number_of_members} active members
                        </p>
                    </div>
                </div>

                <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                    ${dept.description}
                </p>

                <div class="text-xs text-gray-500">
                    ${dept.department_manager}
                </div>

            </div>
        `).join('');
    }

   

    function openModal() {
    document.getElementById('modal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
}



    document.addEventListener("DOMContentLoaded", function () {
        renderCards();
        renderDistribution();
    });



    const colorOptions = [
            { label: 'Orange', value: 'bg-orange-400', barColor: 'bg-orange-400' },
            { label: 'Green', value: 'bg-emerald-400', barColor: 'bg-emerald-400' },
            { label: 'Pink', value: 'bg-pink-400', barColor: 'bg-pink-400' },
            { label: 'Blue', value: 'bg-blue-400', barColor: 'bg-blue-400' },
            { label: 'Violet', value: 'bg-violet-400', barColor: 'bg-violet-400' },
            { label: 'Red', value: 'bg-red-400', barColor: 'bg-red-400' },
            { label: 'Yellow', value: 'bg-yellow-400', barColor: 'bg-yellow-400' },
            { label: 'Cyan', value: 'bg-cyan-400', barColor: 'bg-cyan-400' },
        ];

         function selectColor(color, barColor, btn) {
            document.getElementById('selectedColor').value = color;
            const buttons = document.getElementById('colorPicker').children;
            for (let b of buttons) {
                b.classList.remove('ring-2', 'ring-offset-2', 'ring-gray-400', 'scale-110');
                b.classList.add('hover:scale-105');
            }
            btn.classList.remove('hover:scale-105');
              btn.classList.add('ring-2', 'ring-offset-2', 'ring-gray-400', 'scale-110');
        }





         document.getElementById('selectedColor').value = colorOptions[0].value;
            document.getElementById('selectedBarColor').value = colorOptions[0].barColor;
            renderColorPicker();
            const color = document.getElementById('selectedColor').value;
             function renderColorPicker() {
            const picker = document.getElementById('colorPicker');
            picker.innerHTML = colorOptions.map((color, index) => `
                <button type="button" onclick="selectColor('${color.value}', '${color.barColor}', this)"
                    class="w-8 h-8 rounded-full ${color.value} transition-all ${index === 0 ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : 'hover:scale-105'}"
                    title="${color.label}"></button>
            `).join('');
        }
</script>
</body>
</html>