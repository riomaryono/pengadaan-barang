<li class="sidebar-item has-sub {{ Request::is('admin-marketing/*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-briefcase-fill"></i>
                    <span>Admin Marketing</span>
                </a>
                <ul class="submenu">

                    {{-- Verifikasi Stock --}}
                    <li class="submenu-item {{ Request::is('admin-marketing/verify-stock') ? 'active' : '' }}">
                        <a href="{{ route('admin_marketing.verify_stock') }}" class="submenu-link">Verifikasi Stok</a>
                    </li>

                    {{-- Surat Jalan --}}
                    <li class="submenu-item {{ Request::is('admin-marketing/delivery-orders') ? 'active' : '' }}">
                        <a href="{{ route('admin_marketing.delivery_orders.index') }}" class="submenu-link">Surat Jalan</a>
                    </li>

                    {{-- Purchase Request --}}
                    <li class="submenu-item {{ Request::is('admin-marketing/purchase-requests') ? 'active' : '' }}">
                        <a href="{{ route('admin_marketing.purchase_requests.index') }}" class="submenu-link">Purchase Request</a>
                    </li>

                    {{-- Barang Masuk --}}
                   {{-- Sales History --}}
                    <li class="submenu-item {{ Request::is('admin-marketing/sales-history') || Request::is('admin-marketing/sales-history/print') ? 'active' : '' }}">
                        <a href="{{ route('admin_marketing.sales.history') }}" class="submenu-link">Sales History</a>
                    </li>

                </ul>
            </li>