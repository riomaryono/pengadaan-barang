<li class="sidebar-item has-sub {{ Request::is('sales/orders*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-bag-fill"></i>
                    <span>Sales Orders</span>
                </a>
                <ul class="submenu">
                    <li class="submenu-item {{ Request::is('sales/orders') ? 'active' : '' }}">
                        <a href="{{ route('sales.orders.index') }}" class="submenu-link">Daftar Orders</a>
                    </li>
                    <li class="submenu-item">
                        <a href="{{ route('sales.orders.create') }}" class="submenu-link">Buat Order</a>
                    </li>
                </ul>
            </li>

            {{-- Product Menu --}}
<li class="sidebar-item {{ request()->is('products*') ? 'active' : '' }}">
    <a href="{{ route('products.index') }}" class='sidebar-link'>
        <i class="bi bi-box-seam"></i>
        <span>Products</span>
    </a>
</li>