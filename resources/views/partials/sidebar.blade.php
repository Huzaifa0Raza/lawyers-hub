<div class="d-flex flex-column position-fixed vh-100 shadow" style="width: 250px; background-color: #fcfcfc; font-family: 'Poppins', sans-serif; z-index: 1000;">    
    <div class="p-4 border-bottom border-secondary">
        <h4 class="text-warning mb-0">⚖️ Lawyers</h4>
    </div>

    <ul class="nav flex-column mt-3 px-2">
        <li class="nav-item mb-1">
            <a href="{{ route('lawyer.dashboard') }}" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-house-door me-2"></i> Home
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="#" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-person-badge me-2"></i> E-Profile
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="#" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-people me-2"></i> Clients
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="#" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-briefcase me-2"></i> Cases
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="#" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-calendar-event me-2"></i> Appointments
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="#" class="nav-link text-white rounded py-2 px-3 sidebar-link">
                <i class="bi bi-calendar3 me-2"></i> Calendar
            </a>
        </li>
    </ul>
</div>

<!-- Optional: Sidebar Hover CSS -->
<style>
    .sidebar-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffc107 !important;
        transition: 0.3s ease-in-out;
    }

    .nav-link i {
        background-color:  #8b4513;
        padding: 6px;
        border-radius: 5px;
    }
</style>
