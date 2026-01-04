
<li class="sidebar-item has-sub {{ Request::is('warehouse*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-box-seam"></i>
                    <span>Gudang (Warehouse)</span>
                </a>
                <ul class="submenu">

                    {{-- Dashboard & Surat Jalan --}}
                    <li class="submenu-item {{ Request::is('warehouse') ? 'active' : '' }}">
                        <a href="{{ route('warehouse.index') }}" class="submenu-link">Dashboard</a>
                    </li>

                    {{-- <li class="submenu-item {{ Request::is('warehouse/orders') ? 'active' : '' }}">
                        <a href="{{ route('warehouse.orders') }}" class="submenu-link">Daftar Purchase Order</a>
                    </li> --}}

                    {{-- Barang Masuk --}}
                    {{--  
                    <li class="submenu-item {{ Request::is('warehouse/incoming/create') ? 'active' : '' }}">
                        <a href="{{ route('warehouse.incoming.create') }}" class="submenu-link">Tambah Barang Masuk</a>
                    </li>
                    --}}
                    <li class="submenu-item">
                        <a href="{{ route('warehouse.incoming_products') }}" class="submenu-link">Barang Masuk</a>
                    </li>

                    {{-- Riwayat Inventory --}}
                    <li class="submenu-item {{ Request::is('warehouse/logs') ? 'active' : '' }}">
                        <a href="{{ route('warehouse.logs') }}" class="submenu-link">Riwayat Inventory</a>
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