                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.dashboard') ? 'active' : '' }}" href="{{ route('my.dashboard') }}">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboard</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.profile') ? 'active' : '' }}" href="{{ route('my.profile') }}">
                        <i class="bi bi-person-bounding-box fs-2"></i>
                        <span class="menu-title ms-4">My Profile</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.attendance') ? 'active' : '' }}" href="{{ route('my.attendance') }}">
                        <i class="bi bi-card-list fs-2"></i>
                        <span class="menu-title ms-4">Attendance</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.attendance_summary') ? 'active' : '' }}" href="{{ route('my.attendance_summary') }}">
                        <i class="bi bi-bar-chart-line fs-2"></i>
                        <span class="menu-title ms-4">Attendance Summary</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.tasks*') ? 'active' : '' }}" href="{{ route('my.tasks') }}">
                        <i class="bi bi-check2-square fs-2"></i>
                        <span class="menu-title ms-4">My Tasks</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.leaves') ? 'active' : '' }}" href="{{ route('my.leaves') }}">
                        <i class="bi bi-calendar-plus fs-2"></i>
                        <span class="menu-title ms-4">Leave</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.payslips') ? 'active' : '' }}" href="{{ route('my.payslips') }}">
                        <i class="bi bi-receipt fs-2"></i>
                        <span class="menu-title ms-4">Payslip</span>
                    </a>
                </div>
                <div class="menu-item">
                    <a class="menu-link {{ request()->routeIs('my.ledger') ? 'active' : '' }}" href="{{ route('my.ledger') }}">
                        <i class="bi bi-card-checklist fs-2"></i>
                        <span class="menu-title ms-4">Ledger & Loan</span>
                    </a>
                </div>
<div class="menu-item">
    <a class="menu-link {{ request()->routeIs('my.requisitions*') ? 'active' : '' }}" href="{{ route('my.requisitions') }}">
        <i class="bi bi-file-earmark-text fs-2"></i>
        <span class="menu-title ms-4">Requisition</span>
    </a>
</div>
