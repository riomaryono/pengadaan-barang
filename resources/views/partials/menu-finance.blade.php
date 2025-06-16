<li class="sidebar-item has-sub {{ Request::is('finance*') ? 'active' : '' }}">
                <a href="#" class="sidebar-link">
                    <i class="bi bi-cash-stack"></i>
                    <span>Finance</span>
                </a>
                <ul class="submenu">

                    {{-- Daftar Invoice --}}
                    <li class="submenu-item {{ Request::is('finance/invoices*') ? 'active' : '' }}">
                        <a href="{{ route('finance.delivery_orders') }}" class="submenu-link">
                            Surat Jalan
                        </a>
                    </li>

                    <li class="submenu-item {{ Request::is('finance/invoices*') ? 'active' : '' }}">
                        <a href="{{ route('finance.invoices') }}" class="submenu-link">
                            <i class="bi bi-receipt"></i> Invoice
                        </a>
                    </li>

                    {{-- Sales History --}}
                    <li class="submenu-item {{ Request::is('finance/sales-history') || Request::is('finance/sales-history/print') ? 'active' : '' }}">
                        <a href="{{ route('finance.sales.history') }}" class="submenu-link">Sales History</a>
                    </li>

                </ul>
            </li>
