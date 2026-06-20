<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StaffManager - Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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




    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body {
      font-family: 'Inter', sans-serif;
      background: #f5f5f7;
      color: #1a1a1a;
    }
    .dashboard {
      display: flex;
      min-height: 100vh;
    }
    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 260px;
      background: #000000;
      color: #fff;
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 100;
    }
    .sidebar-header {
      padding: 24px 20px;
      border-bottom: 1px solid #222;
    }
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .logo-icon {
      width: 36px;
      height: 36px;
      background: #c8e94a;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #111;
      font-size: 18px;
      font-weight: 700;
    }
    .logo-text {
      display: flex;
      flex-direction: column;
    }
    .logo-title {
      font-size: 16px;
      font-weight: 700;
      color: #fff;
    }
    .logo-subtitle {
      font-size: 10px;
      color: #777;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-top: 2px;
    }
    .sidebar-nav {
      flex: 1;
      padding: 16px 12px;
    }
    .nav-label {
      font-size: 10px;
      color: #777;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      padding: 0 12px;
      margin-bottom: 10px;
      margin-top: 8px;
    }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 12px;
      border-radius: 8px;
      color: #aaa;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.2s;
      margin-bottom: 2px;
    }
    .nav-item:hover {
      background: #1a1a1a;
      color: #fff;
    }
    .nav-item.active {
      background: #c8e94a;
      color: #111;
      font-weight: 600;
    }
    .nav-item i {
      font-size: 18px;
      width: 20px;
      text-align: center;
    }
    .sidebar-footer {
      padding: 16px;
      border-top: 1px solid #222;
    }
    .user-card {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
    }
    .user-info {
      flex: 1;
    }
    .user-name {
      font-size: 13px;
      font-weight: 600;
      color: #fff;
    }
    .user-role {
      font-size: 11px;
      color: #777;
      margin-top: 1px;
    }
    .user-card i {
      color: #777;
      font-size: 16px;
      cursor: pointer;
    }
    /* ===== MAIN CONTENT ===== */
    .main {
      margin-left: 260px;
      flex: 1;
      min-height: 100vh;
    }
    /* Top Header */
    .topbar {
      background: #fff;
      padding: 14px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid #e5e5e5;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .search-box {
      position: relative;
      width: 340px;
    }
    .search-box i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      font-size: 16px;
    }
    .search-box input {
      width: 100%;
      padding: 10px 14px 10px 40px;
      border: 1px solid #e5e5e5;
      border-radius: 10px;
      font-size: 13px;
      font-family: inherit;
      background: #f8f8f8;
      outline: none;
      transition: all 0.2s;
    }
    .search-box input:focus {
      border-color: #c8e94a;
      background: #fff;
    }
    .search-box input::placeholder {
      color: #aaa;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 18px;
    }
    .notif-btn {
      position: relative;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1px solid #e5e5e5;
      background: #fff;
      cursor: pointer;
      color: #555;
      font-size: 18px;
    }
    .notif-badge {
      position: absolute;
      top: -2px;
      right: -2px;
      width: 16px;
      height: 16px;
      background: #ef4444;
      border-radius: 50%;
      font-size: 9px;
      color: #fff;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
    }
    .topbar-user {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .topbar-user img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
    }
    .topbar-user-info {
      display: flex;
      flex-direction: column;
    }
    .topbar-user-name {
      font-size: 13px;
      font-weight: 600;
      color: #1a1a1a;
    }
    .topbar-user-role {
      font-size: 11px;
      color: #777;
    }
    /* Dashboard Content */
    .content {
      padding: 28px;
    }
    .content-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 24px;
    }
    .content-title h1 {
      font-size: 26px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 4px;
    }
    .content-title p {
      font-size: 13px;
      color: #777;
    }
    .date-badge {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 8px 14px;
      background: #fff;
      border-radius: 8px;
      border: 1px solid #e5e5e5;
      font-size: 12px;
      color: #555;
      font-weight: 500;
    }
    .date-badge i {
      font-size: 14px;
      color: #777;
    }
    /* Stats Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      border: 1px solid #eee;
    }
    .stat-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }
    .stat-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
    }
    .stat-icon.green {
      background: #eefce4;
      color: #22c55e;
    }
    .stat-icon.blue {
      background: #e8f0fe;
      color: #3b82f6;
    }
    .stat-icon.orange {
      background: #fef3e8;
      color: #f59e0b;
    }
    .stat-icon.purple {
      background: #f0e8fe;
      color: #8b5cf6;
    }
    .stat-trend {
      font-size: 11px;
      font-weight: 600;
      color: #22c55e;
    }
    .stat-trend.orange {
      color: #f59e0b;
    }
    .stat-trend.purple {
      color: #8b5cf6;
    }
    .stat-value {
      font-size: 28px;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 4px;
    }
    .stat-label {
      font-size: 12px;
      color: #888;
      font-weight: 500;
    }
    /* Charts Section */
    .charts-row {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 16px;
      margin-bottom: 24px;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      border: 1px solid #eee;
      padding: 20px;
    }
    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 16px;
    }
    .card-title {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 600;
      color: #1a1a1a;
    }
    .card-title i {
      font-size: 16px;
      color: #777;
    }
    .card-legend {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      color: #777;
      font-weight: 500;
    }
    .card-legend span {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #c8e94a;
    }
    .chart-wrapper {
      height: 200px;
      position: relative;
    }
    .chart-wrapper.small {
      height: 180px;
    }
    /* Bottom Section */
    .bottom-row {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 16px;
    }
    .view-all {
      font-size: 12px;
      color: #777;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 4px;
      text-decoration: none;
      cursor: pointer;
    }
    .view-all:hover {
      color: #1a1a1a;
    }
    /* Table */
    .data-table {
      width: 100%;
      border-collapse: collapse;
    }
    .data-table thead th {
      text-align: left;
      padding: 12px 16px;
      font-size: 10px;
      font-weight: 600;
      color: #999;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 1px solid #eee;
    }
    .data-table tbody td {
      padding: 12px 16px;
      border-bottom: 1px solid #f5f5f5;
      font-size: 13px;
      color: #333;
      vertical-align: middle;
    }
    .data-table tbody tr:hover {
      background: #fafafa;
    }
    .employee-cell {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .employee-cell img {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
    }
    .employee-cell .name {
      font-weight: 600;
      color: #1a1a1a;
    }
 .status-badge {
      display: inline-flex;
      align-items: center;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .status-badge.active {
      background: #dcfce7;
      color: #16a34a;
    }
    .status-badge.on-leave {
      background: #fef3e8;
      color: #d97706;
    }
    .status-badge.inactive {
      background: #f3f4f6;
      color: #6b7280;
    }
    /* Activity Feed */
    .activity-list {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .activity-item {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }
    .activity-icon {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .activity-icon i {
      font-size: 14px;
      color: #fff;
    }
    .activity-content {
      flex: 1;
    }
    .activity-text {
      font-size: 12px;
      font-weight: 500;
      color: #1a1a1a;
      line-height: 1.4;
      margin-bottom: 2px;
    }
    .activity-time {
      font-size: 11px;
      color: #999;
    }
    .activity-view-all {
      text-align: center;
      padding-top: 8px;
      font-size: 12px;
      color: #888;
      font-weight: 500;
      cursor: pointer;
    }
    .activity-view-all:hover {
      color: #1a1a1a;
    }
    /* Responsive */
    @media (max-width: 1200px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .charts-row {
        grid-template-columns: 1fr;
      }
      .bottom-row {
        grid-template-columns: 1fr;
      }
    }
    @media (max-width: 768px) {
      .sidebar {
        width: 70px;
      }
      .sidebar-header,
      .nav-label,
      .logo-text,
      .user-info,
      .user-card i,
      .nav-item span {
        display: none;
      }
      .nav-item {
        justify-content: center;
        padding: 14px;
      }
      .nav-item i {
        width: auto;
      }
      .main {
        margin-left: 70px;
      }
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="dashboard">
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
                    <a href="{{ route('dashboard')}}"  class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium bg-lime-400 text-black transition-all" >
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
                    <a href="{{ route('attendance')}}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                        <i class="ri-calendar-check-line text-lg"></i>
                        Attendance
                    </a>
                </nav>
            </div>
     
    </aside>
    <!-- MAIN CONTENT -->
    <main class="main">
      <!-- TOPBAR -->
      
      <!-- CONTENT -->
      <div class="content">
        <!-- Header -->
        <div class="content-header">
          <div class="content-title">
            <h1>Dashboard</h1>
            <p>Welcome back, here's what's happening today.</p>
          </div>
          <div class="date-badge">
            <i class="ri-calendar-line"></i>
            <span>Saturday, May 30, 2026</span>
          </div>
        </div>
        <!-- Stats Grid -->
        <div class="stats-grid">
          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon green">
                <i class="ri-team-line"></i>
              </div>
              <span class="stat-trend">+2 from last month</span>
            </div>
            <div class="stat-value">
   {{ \App\Models\Department::count() }}
</div>
            <div class="stat-label">Total Employees</div>
          </div>
          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon blue">
                <i class="ri-user-smile-line"></i>
              </div>
              <span class="stat-trend">83% of total</span>
            </div>
            <div class="stat-value">10</div>
            <div class="stat-label">Active Now</div>
          </div>
          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon orange">
                <i class="ri-time-line"></i>
              </div>
              <span class="stat-trend orange">1 in progress</span>
            </div>
            <div class="stat-value">6H</div>
            <div class="stat-label">Work hours:</div>
          </div>
          <div class="stat-card">
            <div class="stat-header">
              <div class="stat-icon purple">
                <i class="ri-building-4-line"></i>
              </div>
              <span class="stat-trend purple">5 teams active</span>
            </div>
            <div class="stat-value">{{ \App\Models\Department::count() }}</div>
            <div class="stat-label">Departments</div>
          </div>
        </div>
        <!-- Charts Row -->
        <div class="charts-row">
          <div class="card">
            <div class="card-header">
              <div class="card-title">
                <i class="ri-line-chart-line"></i>
                Attendance Trend
              </div>
              <div class="card-legend">
                <span></span>
                Present %
              </div>
            </div>
            <div class="chart-wrapper">
              <canvas id="attendanceChart"></canvas>
            </div>
          </div>
          
        </div>
        <!-- Bottom Row -->
      
          <!-- Recent Activity -->
         
            
      </div>
    </main>
  </div>
  <script>
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendanceCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
          label: 'Present %',
          data: [86, 88, 91, 89, 92, 90, 94, 91, 93, 95, 93, 94],
          borderColor: '#c8e94a',
          backgroundColor: 'rgba(200, 233, 74, 0.15)',
          borderWidth: 2,
          tension: 0.4,
          fill: true,
          pointRadius: 0,
          pointHoverRadius: 5,
          pointHoverBackgroundColor: '#c8e94a',
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1a1a1a',
            titleColor: '#fff',
            bodyColor: '#fff',
            padding: 10,
            cornerRadius: 8,
            displayColors: false,
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#999', font: { size: 11 } },
            border: { display: false }
          },
          y: {
            min: 70,
            max: 100,
            ticks: {
              stepSize: 10,
              color: '#999',
              font: { size: 11 },
              callback: function(value) { return value; }
            },
            grid: { color: '#f0f0f0', drawBorder: false },
            border: { display: false }
          }
        }
      }
    });
    // Department Chart
    
  </script>
</body>
</html>


