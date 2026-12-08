<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ url('/dashboard') }}" wire:navigate class="brand-link">
            <span class="brand-text fw-light">MedTrack</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" role="menu">
                <li class="nav-item">
                    @php
                        $isInventoryActive = request()->is('dashboard') && request('tab', 'items') === 'items' && request('filter', '') === '';
                    @endphp
                    <a
                        href="{{ url('/dashboard?tab=items') }}"
                        wire:navigate
                        class="nav-link {{ $isInventoryActive ? 'active' : '' }}"
                        @if ($isInventoryActive) aria-current="page" @endif
                    >
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Inventory &amp; Records</p>
                    </a>
                </li>

                <li class="nav-item">
                    @php
                        $isCategoriesActive = request()->is('dashboard') && request('tab') === 'categories';
                    @endphp
                    <a
                        href="{{ url('/dashboard?tab=categories') }}"
                        wire:navigate
                        class="nav-link {{ $isCategoriesActive ? 'active' : '' }}"
                        @if ($isCategoriesActive) aria-current="page" @endif
                    >
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Medical Categories</p>
                    </a>
                </li>

                <li class="nav-item">
                    @php
                        $isExpiringActive = request()->is('dashboard') && request('filter') === 'expiring';
                    @endphp
                    <a
                        href="{{ url('/dashboard?tab=items&filter=expiring') }}"
                        wire:navigate
                        class="nav-link {{ $isExpiringActive ? 'active' : '' }}"
                        @if ($isExpiringActive) aria-current="page" @endif
                    >
                        <i class="nav-icon bi bi-calendar-x"></i>
                        <p>Expiring Soon</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>