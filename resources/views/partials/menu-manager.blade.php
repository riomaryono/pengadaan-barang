<li class="sidebar-item has-sub {{ Request::is('gm*') ? 'active' : '' }}">
    <a href="#" class="sidebar-link">
        <i class="bi bi-person-badge-fill"></i>
        <span>GM Panel</span>
    </a>
    <ul class="submenu">
        {{-- Dashboard --}}
        <li class="submenu-item {{ Request::is('gm') ? 'active' : '' }}">
            <a href="{{ route('gm.dashboard') }}" class="submenu-link">Dashboard</a>
        </li>

        {{-- Purchase Request Approval --}}
        <li class="submenu-item {{ Request::is('gm/purchase-requests') ? 'active' : '' }}">
            <a href="{{ route('gm.purchase_requests') }}" class="submenu-link">Purchase Request</a>
        </li>

        {{-- Sales History --}}
        <li class="submenu-item {{ Request::is('gm/sales-history') || Request::is('gm/sales-history/print') ? 'active' : '' }}">
            <a href="{{ route('gm.sales.history') }}" class="submenu-link">Sales History</a>
        </li>
    </ul>
</li>