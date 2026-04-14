@props(['userType' => 'admin'])

<div id="sidebar">
    <div style="height: 30px;"></div>

    <div class="sidebar-heading">Menu</div>
    <ul class="sidebar-menu">
        <li>
            <a href="{{ $userType === 'admin' ? url('/admin') : url('/operator') }}"
               class="sidebar-item {{ request()->is('admin') || request()->is('operator') ? 'active' : '' }}">
                <i class="fas fa-th-large menu-icon"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-heading mt-2">Items Data</div>
    <ul class="sidebar-menu">
        @if($userType === 'admin')
        <li>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-item {{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i class="fas fa-bars menu-icon"></i> Categories
            </a>
        </li>
        @endif
        <li>
            <a href="{{ $userType === 'admin' ? route('admin.items.index') : url('/operator/items') }}"
               class="sidebar-item {{ request()->is('admin/items*') || request()->is('operator/items*') ? 'active' : '' }}">
                <i class="fas fa-cube menu-icon" style="transform: rotate(45deg);"></i> Items
            </a>
        </li>

        @if($userType === 'operator')
        <li>
            <a href="{{ route('operator.lendings.index') }}" class="sidebar-item {{ request()->is('operator/lendings*') ? 'active' : '' }}">
                <i class="fas fa-sync-alt menu-icon"></i> Lending
            </a>
        </li>
        @endif
    </ul>

    {{-- MENU ACCOUNTS - Dibuat Static (Tidak Bisa Collapse) --}}
    <div class="sidebar-heading mt-2">Accounts</div>
    <ul class="sidebar-menu pb-4">
        <li>
            {{-- Bagian Header User (Sekarang hanya label, bukan tombol klik) --}}
            <div class="sidebar-item {{ request()->is('*users*') ? 'active' : '' }}" style="cursor: default;">
                <i class="fas fa-user menu-icon"></i> Users
            </div>

            {{-- Isi Menu - Langsung ditampilkan (Tanpa ID collapse) --}}
            <div id="usersMenuStatic">
                <ul class="list-unstyled ps-4 ms-3 mt-2 mb-2" style="font-size: 0.95rem;">
                    @if($userType === 'admin')
                        <li class="mb-3">
                            <a href="{{ route('admin.users.index') }}"
                               class="text-white text-decoration-none {{ request()->is('admin/users') ? 'fw-bold border-bottom' : 'opacity-75' }}">
                                <span class="sidebar-dot"></span> Admin
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.operator') }}"
                               class="text-white text-decoration-none {{ request()->is('admin/users/operator') ? 'fw-bold border-bottom' : 'opacity-75' }}">
                                <span class="sidebar-dot"></span> Operator
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('operator.users.edit') }}"
                               class="text-white text-decoration-none {{ request()->is('operator/users/edit') ? 'fw-bold border-bottom' : 'opacity-75' }}">
                                <span class="sidebar-dot"></span> Edit Profile
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </li>
    </ul>
</div>
