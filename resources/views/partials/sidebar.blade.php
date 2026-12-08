@php
    $menuItems = [
        ['label' => 'Beranda', 'url' => '/', 'active' => request()->is('/')],
        ['label' => 'Dashboard Awal', 'url' => '/dashboard', 'active' => request()->is('dashboard')],
    ];
@endphp

<aside id="cb-sidebar" class="cb-sidebar p-3" aria-label="Navigasi Samping">
    <div class="text-uppercase text-muted small fw-semibold mb-2">Navigasi</div>
    <ul class="nav nav-pills flex-column gap-1">
        @foreach ($menuItems as $item)
            <li class="nav-item">
                <a
                    href="{{ url($item['url']) }}"
                    class="nav-link @if ($item['active']) active @else link-body-emphasis @endif"
                >
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

    <hr>
    <p class="text-muted small mb-0">
        Menu fitur bisnis akan ditambahkan pada fase pengembangan berikutnya sesuai kontrak proyek.
    </p>
</aside>
