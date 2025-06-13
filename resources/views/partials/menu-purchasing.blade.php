<li class="sidebar-item has-sub {{ Request::is('purchasing*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-cart-check-fill"></i>
                    <span>Purchasing</span>
                </a>
                <ul class="submenu">

                    {{-- Dashboard Purchasing --}}
                    <li class="submenu-item {{ Request::is('purchasing') ? 'active' : '' }}">
                        <a href="{{ route('purchasing.index') }}" class="submenu-link">Dashboard</a>
                    </li>

                    {{-- Purchase Orders --}}
                    <li class="submenu-item {{ Request::is('purchasing/orders') ? 'active' : '' }}">
                        <a href="{{ route('purchasing.orders') }}" class="submenu-link">Daftar Purchase Order</a>
                    </li>

                </ul>
            </li>
        {{-- Vendor Menu --}}
        <li class="sidebar-item {{ request()->is('vendors*') ? 'active' : '' }}">
            <a href="{{ route('vendors.index') }}" class='sidebar-link'>
                <i class="bi bi-people-fill"></i>
                <span>Vendors</span>
            </a>
        </li>
