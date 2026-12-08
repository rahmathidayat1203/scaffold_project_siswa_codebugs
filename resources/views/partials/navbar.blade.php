<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom">
    <div class="container-fluid">
        <button
            id="cb-sidebar-toggle"
            class="btn btn-outline-light btn-sm d-lg-none me-2"
            type="button"
            aria-controls="cb-sidebar"
            aria-expanded="false"
        >
            Menu
        </button>

        <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
            {{ config('app.name', 'CodeBugs Student Edition') }}
        </a>

        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="badge text-bg-secondary">Fase Scaffold</span>
        </div>
    </div>
</nav>
