<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance · StaffManager HR System</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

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



    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      background: #f5f5f5;
      color: #171717;
      overflow: hidden;
    }
    .layout {
      display: flex;
      min-width: 1024px;
      height: 100vh;
    }
    /* Sidebar */
    .sidebar {
      width: 240px;
      min-width: 240px;
      background: #000000;
      color: #a3a3a3;
      display: flex;
      flex-direction: column;
    }
    .brand {
      padding: 24px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .brand-icon {
      width: 40px; height: 40px;
      background: #a3e635;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      color: #171717;
      font-size: 20px;
    }
    .brand-text { line-height: 1.2; }
    .brand-title { font-size: 15px; font-weight: 600; color: #fff; }
    .brand-sub { font-size: 11px; text-transform: uppercase; letter-spacing: 0.12em; color: #737373; margin-top: 2px; }
    .nav-wrap { padding: 24px 12px; flex: 1; }
    .nav-label { padding: 0 12px; font-size: 10px; letter-spacing: 0.18em; color: #737373; text-transform: uppercase; margin-bottom: 12px; }
    .nav-item {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 12px;
      border-radius: 6px;
      font-size: 14px;
      color: #d4d4d4;
      cursor: pointer;
      transition: background 0.15s;
      border: none; background: none; width: 100%; text-align: left;
    }
    .nav-item:hover { background: rgba(255,255,255,0.05); }
    .nav-item.active { background: #a3e635; color: #171717; font-weight: 600; }
    .nav-item i { font-size: 17px; width: 20px; display: flex; align-items: center; justify-content: center; }
    .user-card {
      padding: 16px 16px 20px;
      border-top: 1px solid rgba(255,255,255,0.05);
      display: flex; align-items: center; justify-content: space-between;
    }
    .user-left { display: flex; align-items: center; gap: 12px; }
    .user-avatar {
      width: 36px; height: 36px;
      background: #a3e635;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: #171717; font-size: 12px; font-weight: 600;
    }
    .user-name { font-size: 14px; color: #fff; font-weight: 500; }
    .user-role { font-size: 11px; color: #737373; margin-top: 2px; }
    .user-grid-btn {
      width: 28px; height: 28px;
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      color: #737373; cursor: pointer; border: none; background: none;
    }
    .user-grid-btn:hover { background: rgba(255,255,255,0.08); }
    /* Main area */
    .main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
      overflow-y: auto;
    }
    /* Topbar */
    .topbar {
      height: 64px;
      background: #fff;
      border-bottom: 1px solid rgba(229,229,229,0.7);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 32px;
      flex-shrink: 0;
    }
    .search-box {
      position: relative;
      width: 320px;
    }
    .search-box i {
      position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
      color: #a3a3a3; font-size: 14px;
    }
    .search-box input {
      width: 100%;
      padding: 8px 12px 8px 36px;
      border-radius: 6px;
      border: 1px solid transparent;
      background: rgba(245,245,245,0.8);
      font-size: 14px;
      color: #404040;
      outline: none;
    }
    .search-box input:focus {
      border-color: #d4d4d4;
      background: #fff;
    }
    .search-box input::placeholder { color: #a3a3a3; }
    .topbar-right { display: flex; align-items: center; gap: 16px; }
    .notif-btn {
      position: relative;
      width: 36px; height: 36px;
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      color: #525252; cursor: pointer; border: none; background: none;
    }
    .notif-btn:hover { background: #f5f5f5; }
    .notif-dot {
      position: absolute; top: 6px; right: 6px;
      width: 8px; height: 8px;
      background: #f43f5e;
      border-radius: 50%;
    }
    .user-btn {
      display: flex; align-items: center; gap: 8px;
      padding: 4px 8px 4px 4px;
      border-radius: 999px;
      cursor: pointer; border: none; background: none;
    }
    .user-btn:hover { background: #f5f5f5; }
    .user-btn-avatar {
      width: 32px; height: 32px;
      background: #fbbf24;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      color: #171717; font-size: 12px; font-weight: 600;
    }
    .user-btn-name { font-size: 14px; color: #262626; font-weight: 500; }
    .user-btn i { color: #a3a3a3; }
    /* Content */
    .content {
      padding: 28px 32px;
    }
    .page-header {
      display: flex; align-items: flex-start; justify-content: space-between;
      margin-bottom: 28px;
    }
    .page-title { font-size: 24px; font-weight: 600; color: #171717; letter-spacing: -0.02em; }
    .page-sub { font-size: 14px; color: #737373; margin-top: 4px; }
    .header-actions { display: flex; align-items: center; gap: 12px; }
    .btn-outline {
      display: flex; align-items: center; gap: 6px;
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #e5e5e5;
      background: #fff;
      font-size: 14px;
      color: #404040;
      cursor: pointer;
    }
    .btn-outline:hover { background: #fafafa; }
    .btn-outline i { color: #a3a3a3; }
    .btn-dark {
      display: flex; align-items: center; gap: 6px;
      padding: 8px 16px;
      border-radius: 6px;
      border: none;
      background: #171717;
      font-size: 14px;
      color: #fff;
      cursor: pointer;
    }
    .btn-dark:hover { background: #262626; }
    /* Stats cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: #fff;
      border: 1px solid rgba(229,229,229,0.7);
      border-radius: 12px;
      padding: 16px 20px;
      display: flex; align-items: center; gap: 16px;
    }
    .stat-icon {
      width: 44px; height: 44px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
    }
    .stat-icon.present { background: #f0fdf4; color: #10b981; }
    .stat-icon.absent { background: #fef2f2; color: #ef4444; }
    .stat-icon.late { background: #fefce8; color: #eab308; }
    .stat-icon.half { background: #f0f9ff; color: #0ea5e9; }
    .stat-value { font-size: 24px; font-weight: 600; color: #171717; }
    .stat-label { font-size: 12px; color: #737373; margin-top: 4px; }
    /* Calendar */
    .calendar-card {
      background: #fff;
      border: 1px solid rgba(229,229,229,0.7);
      border-radius: 12px;
      padding: 20px;
    }
    .calendar-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 16px;
    }
    .calendar-title-wrap {
      display: flex; align-items: center; gap: 8px;
    }
    .calendar-title-icon {
      width: 28px; height: 28px;
      background: #ecfccb;
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      color: #65a30d; font-size: 14px;
    }
    .calendar-title { font-size: 14px; font-weight: 600; color: #171717; }
    .calendar-date { font-size: 12px; color: #a3a3a3; }
    .cal-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .cal-table th {
      text-align: left;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: #a3a3a3;
      font-weight: 500;
      padding-bottom: 12px;
      padding-left: 8px;
    }
    .cal-table th.day-col {
      width: 28px;
      text-align: center;
      font-size: 11px;
      padding-left: 0;
    }
    .cal-table td { padding: 6px 0; }
    .cal-table td.emp-cell { padding-left: 8px; padding-right: 12px; }
    .cal-table tr:nth-child(even) { background: rgba(245,245,245,0.6); }
    .emp-row {
      display: flex; align-items: center; gap: 10px;
    }
    .emp-avatar {
      width: 28px; height: 28px;
      border-radius: 47%;
      display: flex; align-items: center; justify-content: center;
      color: #fff;
      font-size: 11px;
      font-weight: 600;
    }
    .emp-name { font-size: 14px; color: #262626; white-space: nowrap; }
    .status-dot {
      width: 20px; height: 20px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 10px;
      margin: 0 auto;
    }
    .status-dot.present { background: #bbf7d0; color: #15803d; }
    .status-dot.absent { background: #fecaca; color: #dc2626; }
    .status-dot.late { background: #fef08a; color: #a16207; }
    .status-dot.half { background: #bae6fd; color: #0284c7; }
    .status-dot.none { border: 1.5px solid #e5e5e5; color: transparent; }
    .legend {
      display: flex; align-items: center; gap: 20px;
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid #f5f5f5;
      font-size: 12px;
      color: #525252;
    }
    .legend-item {
      display: flex; align-items: center; gap: 8px;
    }
    .legend-dot {
      width: 20px; height: 20px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
       font-size: 10px;
      margin: 0 auto;
    }
    .status-dot.present { background: #bbf7d0; color: #15803d; }
    .status-dot.absent { background: #fecaca; color: #dc2626; }
    .status-dot.late { background: #fef08a; color: #a16207; }
    .status-dot.half { background: #bae6fd; color: #0284c7; }
    .status-dot.none { border: 1.5px solid #e5e5e5; color: transparent; }
    .legend {
      display: flex; align-items: center; gap: 20px;
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid #f5f5f5;
      font-size: 12px;
      color: #525252;
    }
    .legend-item {
      display: flex; align-items: center; gap: 8px;
    }
    .legend-dot {
      width: 20px; height: 20px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 10px;
    }
    .legend-dot.present { background: #bbf7d0; color: #15803d; }
    .legend-dot.absent { background: #fecaca; color: #dc2626; }
    .legend-dot.late { background: #fef08a; color: #a16207; }
    .legend-dot.half { background: #bae6fd; color: #0284c7; }
    /* Modal */
    .modal-overlay {
      position: fixed; inset: 0;
      z-index: 50;
      display: none; align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal-backdrop {
      position: absolute; inset: 0;
      background: rgba(0,0,0,0.4);
    }
    .modal-box {
      position: relative;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
      width: 420px;
      max-width: 90vw;
      padding: 24px;
    }
    .modal-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 20px;
    }
    .modal-title { font-size: 18px; font-weight: 600; color: #171717; }
    .modal-close {
      width: 32px; height: 32px;
      border-radius: 8px;
      border: none; background: none;
      display: flex; align-items: center; justify-content: center;
      color: #a3a3a3; cursor: pointer;
    }
    .modal-close:hover { background: #f5f5f5; }
    .form-group { margin-bottom: 16px; }
    .form-label {
      display: block;
      font-size: 12px;
      font-weight: 500;
      color: #a3a3a3;
      margin-bottom: 6px;
    }
    .form-input, .form-select {
      width: 100%;
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #e5e5e5;
      background: #fff;
      font-size: 14px;
      color: #262626;
      outline: none;
      font-family: inherit;
    }
    .form-input:focus, .form-select:focus { border-color: #a3a3a3; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-select-wrap { position: relative; }
    .form-select-wrap i {
      position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
      color: #a3a3a3; pointer-events: none;
    }
    .form-select { appearance: none; padding-right: 32px; }
    .form-textarea {
      width: 100%;
      padding: 10px 12px;
      border-radius: 6px;
      border: 1px solid #e5e5e5;
      background: #fff;
      font-size: 14px;
      color: #262626;
      outline: none;
      font-family: inherit;
      resize: none;
    }
    .form-textarea:focus { border-color: #a3a3a3; }
    .char-count { font-size: 11px; color: #a3a3a3; text-align: right; margin-top: 4px; }
    .form-error { font-size: 11px; color: #f43f5e; margin-top: 4px; }
    .modal-actions {
      display: flex; align-items: center; justify-content: flex-end;
      gap: 8px; padding-top: 8px;
    }
    .btn-cancel {
      padding: 8px 16px;
      border-radius: 6px;
      border: 1px solid #e5e5e5;
      background: #fff;
      font-size: 14px;
      color: #404040;
      cursor: pointer;
    }
    .btn-cancel:hover { background: #fafafa; }
    .btn-submit {
      padding: 8px 16px;
      border-radius: 6px;
      border: none;
      background: #171717;
      font-size: 14px;
      color: #fff;
      cursor: pointer;
    }
    .btn-submit:hover { background: #262626; }
  </style>
</head>
<body>
  <div class="layout">
    <!-- Sidebar -->
   <!-- SIDEBAR -->
    <aside class="sidebar">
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
       <div class="px-4 mt-2">
                <p class="text-gray-600 text-[10px] uppercase tracking-wider font-medium px-3 mb-2">Main Menu</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all"   >
                        <i class="ri-dashboard-line text-lg"></i>
                        Dashboard
                    </a>
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        <i class="ri-team-line text-lg"></i>
                        Employees
                    </a>
                    <a href="{{ route('departments')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all" >
                        <i class="ri-building-line text-lg"></i>
                        Departments
                    </a>
                    <a href="{{ route('attendance')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium bg-lime-400 text-black transition-all">
                        <i class="ri-calendar-check-line text-lg"></i>
                        Attendance
                    </a>
                </nav>
            </div>
     
    </aside>
    <!-- Main -->
    <div class="main">
      <!-- Topbar -->
      
      <!-- Content -->
      <main class="content">
        <div class="page-header">
          <div>
            <h1 class="page-title">Attendance</h1>
            <p class="page-sub">Track attendance and absences</p>
          </div>
          <div class="header-actions">
            <button  class="btn-outline">June 2026 </button>
            <button class="btn-dark" onclick="openModal()"><i class="ri-add-line"></i> Add Absence</button>
          </div>
        </div>
        <!-- Stats -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-icon present"><i class="ri-check-line"></i></div>
            <div >
              <div class="stat-value" id="stat-present">145</div>
              <div class="stat-label">Present</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon absent"><i class="ri-close-line"></i></div>
            <div>
              <div class="stat-value" id="stat-absent">2</div>
              <div class="stat-label">Absent</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon late"><i class="ri-time-line"></i></div>
            <div>
              <div class="stat-value" id="stat-late">3</div>
              <div class="stat-label">Late</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon half"><i class="ri-contrast-2-line"></i></div>
            <div>
              <div class="stat-value" id="stat-half">0</div>
              <div class="stat-label">Half Day</div>
            </div>
          </div>
        </div>
        <!-- Calendar -->
        <div class="calendar-card">
          <div class="calendar-header">
            <div class="calendar-title-wrap">
              <div class="calendar-title-icon"><i class="ri-calendar-line"></i></div>
              <div class="calendar-title">Attendance Calendar</div>
            </div>
            <div class="calendar-date">June 2026</div>
          </div>
          <div style="overflow-x:auto;">
            <table class="cal-table">
              <thead>
                <tr>
                  <th>EMPLOYEE</th>
                  <th class="day-col">1</th>
                  <th class="day-col">2</th>
                  <th class="day-col">3</th>
                  <th class="day-col">4</th>
                  <th class="day-col">5</th>
                  <th class="day-col">6</th>
                  <th class="day-col">7</th>
                  <th class="day-col">8</th>
                  <th class="day-col">9</th>
                  <th class="day-col">10</th>
                  <th class="day-col">11</th>
                  <th class="day-col">12</th>
                  <th class="day-col">13</th>
                  <th class="day-col">14</th>
                  <th class="day-col">15</th>
                  <th class="day-col">16</th>
                  <th class="day-col">17</th>
                  <th class="day-col">18</th>
                  <th class="day-col">19</th>
                  <th class="day-col">20</th>
                  <th class="day-col">21</th>
                  <th class="day-col">22</th>
                  <th class="day-col">23</th>
                  <th class="day-col">24</th>
                  <th class="day-col">25</th>
                  <th class="day-col">26</th>
                  <th class="day-col">27</th>
                  <th class="day-col">28</th>
                  <th class="day-col">29</th>
                  <th class="day-col">30</th>
                </tr>
              </thead>
              <tbody id="calendar-body"></tbody>
            </table>
          </div>
          <div class="legend">
                     <div class="legend-item"><span class="legend-dot present"><i class="ri-check-line"></i></span> Present</div>
            <div class="legend-item"><span class="legend-dot absent"><i class="ri-close-line"></i></span> Absent</div>
            <div class="legend-item"><span class="legend-dot late"><i class="ri-time-line"></i></span> Late</div>
            <div class="legend-item"><span class="legend-dot half"><i class="ri-contrast-2-line"></i></span> Half Day</div>
          </div>
        </div>
      </main>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal-overlay" id="modal">
    <div class="modal-backdrop" onclick="closeModal()"></div>
    <div class="modal-box">
      <div class="modal-header">
        <div class="modal-title">Add Absence</div>
        <button class="modal-close" onclick="closeModal()"><i class="ri-close-line"></i></button>
      </div>
      <form onsubmit="submitAbsence(event)">
        <div class="form-group">
          <label class="form-label">Employee</label>
          <div class="form-select-wrap">
<select class="form-select" id="m-emp"></select>           
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Day</label>
            <input type="number" class="form-input" id="m-day" min="1" max="30" value="1">
            <div class="form-error" id="m-error"></div>
          </div>
          <div class="form-group">
            <label class="form-label">Type</label>
            <div class="form-select-wrap">
              <select class="form-select" id="m-type">
                <option value="absent">Absent</option>
                <option value="late">Late</option>
                <option value="half">Half Day</option>
               
              </select>
              <i class="ri-arrow-down-s-line"></i>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Note</label>
          <textarea class="form-textarea" id="m-note" rows="3" maxlength="500" placeholder="Optional reason or note..."></textarea>
          <div class="char-count" id="m-count">0/500</div>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
          <button type="submit" class="btn-submit">Add Absence</button>
        </div>
      </form>
    </div>
  </div>
  <script>
const employees = @json($employees);
const absences = @json($absences);
 employees.forEach(emp => {
    emp.name = emp.first_name + " " + emp.last_name;
    
     
     const today = new Date().getDate();
employees.forEach(emp => {
    emp.attendance = Array(31).fill("none");

    for (let i = 0; i < today; i++) {
        emp.attendance[i] = "present";
    }
});
});
absences.forEach(a => {
    const emp = employees.find(e => e.id === a.employee_id);

    if (emp) {
        emp.attendance[a.day - 1] = a.type;
    }
});
    const fullDays = 30;
    const statusIcons = { present: "ri-check-line", 
    absent: "ri-close-line", 
    late: "ri-time-line", 
    half: "ri-contrast-2-line",
     none: "" };
    employees.forEach(e => {
      while (e.attendance.length < fullDays) e.attendance.push("none");
    });
    function renderCalendar() {
      const tbody = document.getElementById('calendar-body');
      tbody.innerHTML = employees.map((emp, idx) => {
        const cells = emp.attendance.map((s, i) => {
          const cls = s === 'none' ? 'none' : s;
          const icon = statusIcons[s];
          const iconHtml = icon ? `<i class="${icon}"></i>` : '';
          return `<td><div class="status-dot ${cls}">${iconHtml}</div></td>`;
        }).join('');
        return `
          <tr>
            <td class="emp-cell">
              <div class="emp-row">
<img src="${emp.photo}"
     class="emp-avatar"
     style="object-fit:cover;" />                <span class="emp-name">${emp.name}  </span>
              </div>
            </td>
              ${cells}
          </tr>
        `;
      }).join('');
      updateStats();
    }
    function updateStats() {
      const totals = { present: 0, absent: 0, late: 0, half: 0, none: 0 };
      employees.forEach(e => e.attendance.forEach(a => { if (totals[a] !== undefined) totals[a]++; }));
      document.getElementById('stat-present').textContent = totals.present;
      document.getElementById('stat-absent').textContent = totals.absent;
      document.getElementById('stat-late').textContent = totals.late;
      document.getElementById('stat-half').textContent = totals.half;
    }

















    function setNav(el, id) {
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
      el.classList.add('active');
    }
   function openModal() {

    const sel = document.getElementById('m-emp');

    sel.innerHTML = employees.map(emp => `
        <option value="${emp.id}">
            ${emp.name}
        </option>
    `).join('');

    document.getElementById('modal').classList.add('open');
}
    function closeModal() {
      document.getElementById('modal').classList.remove('open');
      document.getElementById('m-error').textContent = '';
    }
    document.getElementById('m-note').addEventListener('input', function() {
      document.getElementById('m-count').textContent = this.value.length + '/500';
    });
   function submitAbsence(e) {
  e.preventDefault();

  const empId = document.getElementById('m-emp').value;
  const day = document.getElementById('m-day').value;
  const type = document.getElementById('m-type').value;
  const note = document.getElementById('m-note').value;

  fetch("/absences", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({
      employee_id: empId,
      day: day,
      type: type,
      note: note
    })
  })
  .then(res => res.json())
  .then(data => {
    closeModal();

    // reload page data after insert
    location.reload();
  })
  .catch(err => {
    console.log(err);
  });
}
    renderCalendar();
  </script>
</body>
</html>