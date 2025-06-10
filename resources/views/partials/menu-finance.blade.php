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

                    {{-- Daftar Pembayaran --}}
                    <li class="submenu-item {{ Request::is('finance/payments') ? 'active' : '' }}">
                        <a href="{{ route('finance.payments.index') }}" class="submenu-link">
                            <i class="bi bi-credit-card-2-front"></i> Pembayaran
                        </a>
                    </li>

                    {{-- Input Pembayaran --}}
                    <li class="submenu-item {{ Request::is('finance/payments/create') ? 'active' : '' }}">
                        <a href="{{ route('finance.payments.create') }}" class="submenu-link">
                            <i class="bi bi-wallet2"></i> Input Pembayaran
                        </a>
                    </li>

                    {{-- Laporan Keuangan --}}
                    <li class="submenu-item {{ Request::is('finance/reports*') ? 'active' : '' }}">
                        <a href="{{ route('finance.reports') }}" class="submenu-link">
                            <i class="bi bi-graph-up"></i> Laporan
                        </a>
                    </li>
                </ul>
            </li>
