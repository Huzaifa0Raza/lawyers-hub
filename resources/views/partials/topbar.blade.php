<nav class="navbar shadow-sm py-3" style="margin-left: 250px; height: 70px; background-color: #fff8e7; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        
        <div class="d-flex align-items-center">
            <i class="bi bi-person-circle fs-4 text-secondary me-2"></i>
            <span class="fw-semibold fs-5 text-dark">Welcome, {{ Auth::user()->name }}</span>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-2 px-3 py-2">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </div>
</nav>

<style>
.navbar span {
    letter-spacing: 0.3px;
}
.btn-outline-danger:hover {
    background-color: #dc3545;
    color: white;
    transition: 0.3s ease-in-out;
}
</style>